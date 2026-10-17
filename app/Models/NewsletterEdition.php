<?php

namespace App\Models;

use Database\Factories\NewsletterEditionFactory;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * A newsletter sent from Mailchimp, kept as a public archive page. The email as Mailchimp
 * archived it is kept in source_html; content_html is the cleaned copy shown on the site.
 */
#[Fillable(['mailchimp_campaign_id', 'subject', 'slug', 'preview_text', 'sent_at', 'source_html', 'content_html', 'is_hidden'])]
class NewsletterEdition extends Model
{
    /** @use HasFactory<NewsletterEditionFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'is_hidden' => 'boolean',
        ];
    }

    /**
     * Limit the query to editions shown in the public archive.
     *
     * @param  Builder<static>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_hidden', false);
    }

    /**
     * Make a slug from the subject that no other edition uses, adding a number when it clashes.
     */
    public static function uniqueSlugFor(string $subject, DateTimeInterface $sentAt): string
    {
        $base = Str::slug($subject) ?: 'newsletter-'.$sentAt->format('Y-m-d');
        $slug = $base;

        for ($suffix = 2; static::where('slug', $slug)->exists(); $suffix++) {
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }
}
