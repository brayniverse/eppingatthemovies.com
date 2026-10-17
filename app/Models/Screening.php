<?php

namespace App\Models;

use App\Concerns\HasPublishingWorkflow;
use App\Enums\Permission;
use Database\Factories\ScreeningFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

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

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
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

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }
}
