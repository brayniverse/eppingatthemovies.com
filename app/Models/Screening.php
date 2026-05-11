<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Screening extends Model
{
    /** @use HasFactory<\Database\Factories\ScreeningFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'imdb_id',
        'tmdb_id',
        'starts_at',
        'location',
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
            'visible_after' => 'datetime',
            'adult_price' => 'integer',
            'child_price' => 'integer',
            'year' => 'integer',
            'runtime' => 'integer',
            'cast' => 'array',
        ];
    }

    public function tmdbData(): ?array
    {
        if (! $this->tmdb_id) {
            return null;
        }

        return Cache::get("tmdb.{$this->tmdb_id}");
    }

    protected function effectiveTitle(): Attribute
    {
        return Attribute::get(fn () => $this->title ?? $this->tmdbData()['title'] ?? null);
    }

    protected function effectiveDirector(): Attribute
    {
        return Attribute::get(fn () => $this->director ?? $this->tmdbData()['director'] ?? null);
    }

    protected function effectiveYear(): Attribute
    {
        return Attribute::get(fn () => $this->year ?? $this->tmdbData()['year'] ?? null);
    }

    protected function effectiveRuntime(): Attribute
    {
        return Attribute::get(fn () => $this->runtime ?? $this->tmdbData()['runtime'] ?? null);
    }

    protected function effectiveCertificate(): Attribute
    {
        return Attribute::get(fn () => $this->certificate ?? $this->tmdbData()['certificate'] ?? null);
    }

    protected function effectiveSynopsis(): Attribute
    {
        return Attribute::get(fn () => $this->synopsis ?? $this->tmdbData()['synopsis'] ?? null);
    }

    protected function effectiveCast(): Attribute
    {
        return Attribute::get(fn () => $this->cast ?? $this->tmdbData()['cast'] ?? []);
    }

    protected function effectivePosterUrl(): Attribute
    {
        return Attribute::get(fn () => $this->poster_url ?? $this->tmdbData()['poster_url'] ?? null);
    }

    protected function effectiveBackdropUrl(): Attribute
    {
        return Attribute::get(fn () => $this->backdrop_url ?? $this->tmdbData()['backdrop_url'] ?? null);
    }

    public function scopeVisible($query): void
    {
        $query->where(function ($q) {
            $q->whereNull('visible_after')->orWhere('visible_after', '<=', now());
        });
    }

    public function scopeUpcoming($query): void
    {
        $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }
}
