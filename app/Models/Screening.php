<?php

namespace App\Models;

use App\Enums\ScreeningStatus;
use App\Enums\ScreeningTransition;
use Database\Factories\ScreeningFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Screening extends Model
{
    /** @use HasFactory<ScreeningFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'imdb_id',
        'tmdb_id',
        'starts_at',
        'venue_id',
        'adult_price',
        'child_price',
        'visible_after',
        'title',
        'director',
        'year',
        'runtime',
        'certificate',
        'synopsis',
        'cast',
        'poster_url',
        'backdrop_url',
        'eventbrite_url',
    ];

    /**
     * The details a screening must have before it can be submitted, approved or reinstated.
     *
     * @var array<string, string>
     */
    public const array REQUIRED_FOR_PUBLISHING = [
        'title' => 'a title',
        'starts_at' => 'a date and time',
        'venue_id' => 'a venue',
        'adult_price' => 'an adult price',
    ];

    protected function casts(): array
    {
        return [
            'status' => ScreeningStatus::class,
            'starts_at' => 'datetime',
            'visible_after' => 'datetime',
            'adult_price' => 'integer',
            'child_price' => 'integer',
            'year' => 'integer',
            'runtime' => 'integer',
            'cast' => 'array',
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
     * Get the history of status changes, newest first.
     *
     * @return HasMany<ScreeningReview, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(ScreeningReview::class)->latest()->latest('id');
    }

    /**
     * Get the user who most recently submitted the screening for review.
     */
    public function submitter(): ?User
    {
        return $this->reviews()->where('transition', ScreeningTransition::Submit)->first()?->user;
    }

    /**
     * Get the human-readable names of required details the screening is missing.
     *
     * @return list<string>
     */
    public function missingPublishingDetails(): array
    {
        return collect(self::REQUIRED_FOR_PUBLISHING)
            ->filter(fn (string $description, string $attribute) => blank($this->{$attribute}))
            ->values()
            ->all();
    }

    /**
     * Limit to screenings shown on the public website: approved or cancelled, and past their announce date.
     */
    public function scopeVisible(Builder $query): void
    {
        $query
            ->whereIn('status', [ScreeningStatus::Approved, ScreeningStatus::Cancelled])
            ->where(function (Builder $query) {
                $query->whereNull('visible_after')->orWhere('visible_after', '<=', now());
            });
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }
}
