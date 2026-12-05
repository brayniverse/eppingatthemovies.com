<?php

namespace App\Models;

use App\Concerns\HasPublishingWorkflow;
use App\Enums\EventbriteSyncStatus;
use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Enums\TicketAvailability;
use App\Jobs\SyncEventbriteEvent;
use App\Services\EventbriteService;
use Database\Factories\ScreeningFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Screening extends Model
{
    /** @use HasFactory<ScreeningFactory> */
    use HasFactory;

    use HasPublishingWorkflow, SoftDeletes;

    /**
     * @return array{view: Permission, edit: Permission, publish: Permission}
     */
    public static function publishingPermissions(): array
    {
        return ['view' => Permission::ProgrammeView, 'edit' => Permission::ProgrammeEdit, 'publish' => Permission::ProgrammePublish];
    }

    /**
     * The details a screening must have before it can be submitted, approved or reinstated.
     *
     * @return array<string, string>
     */
    public static function publishingRequirements(): array
    {
        return [
            'title' => 'a title',
            'starts_at' => 'a date and time',
            'venue_id' => 'a venue',
            'adult_price' => 'an adult price',
            'ticket_capacity' => 'a capacity',
        ];
    }

    public function publishingTitle(): string
    {
        return $this->title ?? 'Untitled screening';
    }

    public function adminUrl(): string
    {
        return route('admin.programme.show', $this);
    }

    protected $fillable = [
        'imdb_id',
        'tmdb_id',
        'starts_at',
        'doors_open_minutes_before',
        'venue_id',
        'adult_price',
        'child_price',
        'price_note',
        'capacity',
        'visible_after',
        'title',
        'director',
        'year',
        'runtime',
        'certificate',
        'synopsis',
        'cast',
        'accompaniment',
        'poster_url',
        'backdrop_url',
    ];

    /**
     * The details copied to the screening's Eventbrite event, so changing one needs a sync.
     *
     * @var list<string>
     */
    private const array EVENTBRITE_DETAILS = [
        'status',
        'title',
        'starts_at',
        'doors_open_minutes_before',
        'venue_id',
        'adult_price',
        'child_price',
        'price_note',
        'capacity',
        'visible_after',
        'director',
        'year',
        'runtime',
        'certificate',
        'synopsis',
        'cast',
        'accompaniment',
        'backdrop_url',
    ];

    /**
     * The note shown beside the price when a screening has none of its own.
     */
    public const string DEFAULT_PRICE_NOTE = 'No booking fee';

    /**
     * The adult price, in pence, new screenings start with.
     */
    public const int DEFAULT_ADULT_PRICE = 700;

    protected static function booted(): void
    {
        static::saving(function (Screening $screening) {
            if ($screening->slug === null && $screening->title !== null && $screening->status?->isPublic()) {
                $screening->assignSlug();
            }
        });

        static::updated(function (Screening $screening) {
            if ($screening->wasChanged(self::EVENTBRITE_DETAILS)) {
                $screening->queueEventbriteSync();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'doors_open_minutes_before' => 'integer',
            'adult_price' => 'integer',
            'child_price' => 'integer',
            'capacity' => 'integer',
            'year' => 'integer',
            'runtime' => 'integer',
            'cast' => 'array',
            'eventbrite_ticket_classes' => 'array',
            'eventbrite_published_at' => 'datetime',
            'eventbrite_sync_status' => EventbriteSyncStatus::class,
            'eventbrite_synced_at' => 'datetime',
            'eventbrite_tickets_sold' => 'integer',
            'eventbrite_sales_counted_at' => 'datetime',
        ];
    }

    /**
     * Get the venue, including archived venues so past screenings keep their link.
     *
     * @return BelongsTo<Venue, $this>
     */
    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class)->withTrashed();
    }

    /**
     * Get the number of tickets on sale: the screening's own capacity, or else its venue's.
     *
     * @return Attribute<int|null, never>
     */
    protected function ticketCapacity(): Attribute
    {
        return Attribute::get(fn () => $this->capacity ?? $this->venue?->capacity);
    }

    /**
     * Get when doors open, or null while the screening has no date.
     *
     * @return Attribute<Carbon|null, never>
     */
    protected function doorsOpenAt(): Attribute
    {
        return Attribute::get(fn () => $this->starts_at?->copy()->subMinutes($this->doors_open_minutes_before ?? 30));
    }

    /**
     * Get the note shown beside the price: the screening's own, or else the default.
     *
     * @return Attribute<string, never>
     */
    protected function displayPriceNote(): Attribute
    {
        return Attribute::get(fn () => $this->price_note ?? self::DEFAULT_PRICE_NOTE);
    }

    /**
     * Describe how many tickets are left, or null when there are plenty or sales are unknown.
     */
    public function ticketAvailability(): ?TicketAvailability
    {
        if ($this->eventbrite_tickets_sold === null || $this->ticket_capacity === null) {
            return null;
        }

        return TicketAvailability::forTickets($this->ticket_capacity - $this->eventbrite_tickets_sold, $this->ticket_capacity);
    }

    /**
     * Get the organiser's Eventbrite dashboard for the screening's event.
     */
    public function eventbriteDashboardUrl(): ?string
    {
        return $this->eventbrite_event_id === null ? null : "https://www.eventbrite.co.uk/myevent?eid={$this->eventbrite_event_id}";
    }

    /**
     * Determine whether the screening has, or should now have, an Eventbrite event.
     *
     * Events are created once a screening is approved, and never for screenings already over.
     */
    public function shouldSyncToEventbrite(): bool
    {
        return $this->eventbrite_event_id !== null
            || ($this->status === PublishingStatus::Approved && $this->starts_at?->isFuture());
    }

    /**
     * Queue a sync of the screening's details and status to its Eventbrite event.
     */
    public function queueEventbriteSync(): void
    {
        if (! EventbriteService::isConfigured() || ! $this->shouldSyncToEventbrite()) {
            return;
        }

        $this->forceFill(['eventbrite_sync_status' => EventbriteSyncStatus::Pending, 'eventbrite_sync_error' => null])->saveQuietly();

        SyncEventbriteEvent::dispatch($this)->afterCommit();
    }

    /**
     * Give the screening the public URL slug it keeps from then on, even if its title or date changes.
     *
     * The film's title is used when no other screening has it, then the title with the month and
     * year of the screening, and finally a number.
     */
    public function assignSlug(): static
    {
        $base = Str::slug($this->title) ?: 'film';
        $candidates = [$base];

        if ($this->starts_at !== null) {
            $candidates[] = $base.'-'.Str::lower($this->starts_at->setTimezone(config('app.display_timezone'))->format('M-Y'));
        }

        $slug = collect($candidates)->first(fn (string $candidate) => ! $this->slugIsTaken($candidate));

        $fallback = end($candidates);

        for ($suffix = 2; $slug === null; $suffix++) {
            $slug = $this->slugIsTaken("{$fallback}-{$suffix}") ? null : "{$fallback}-{$suffix}";
        }

        $this->slug = $slug;

        return $this;
    }

    private function slugIsTaken(string $slug): bool
    {
        return static::withTrashed()
            ->where('slug', $slug)
            ->when($this->exists, fn (Builder $query) => $query->whereKeyNot($this->getKey()))
            ->exists();
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }
}
