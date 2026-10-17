<?php

namespace App\Models;

use App\Concerns\HasPublishingWorkflow;
use App\Enums\Permission;
use App\Enums\PublishingTransition;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'summary', 'content', 'cover_image_path', 'visible_after', 'user_id'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasPublishingWorkflow, SoftDeletes;

    /**
     * @return array{view: Permission, edit: Permission, publish: Permission}
     */
    public static function publishingPermissions(): array
    {
        return ['view' => Permission::PostsView, 'edit' => Permission::PostsEdit, 'publish' => Permission::PostsPublish];
    }

    /**
     * The details a post must have before it can be submitted or approved.
     *
     * @return array<string, string>
     */
    public static function publishingRequirements(): array
    {
        return [
            'title' => 'a title',
            'content' => 'some content',
        ];
    }

    /**
     * Posts are never cancelled; they are unpublished instead.
     *
     * @return list<PublishingTransition>
     */
    public static function publishingTransitions(): array
    {
        return array_values(array_filter(
            PublishingTransition::cases(),
            fn (PublishingTransition $transition) => ! in_array($transition, [PublishingTransition::Cancel, PublishingTransition::Reinstate], true),
        ));
    }

    public function publishingTitle(): string
    {
        return $this->title;
    }

    public function adminUrl(): string
    {
        return route('admin.news.show', $this);
    }

    /**
     * Get the author; null once that user has been deleted.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Render the Markdown content as HTML, stripping raw HTML and unsafe links.
     */
    public function contentHtml(): string
    {
        return self::renderMarkdown($this->content ?? '');
    }

    /**
     * Render Markdown the way posts are shown publicly.
     */
    public static function renderMarkdown(string $markdown): string
    {
        return Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /**
     * Get the public URL of the cover image.
     */
    public function coverImageUrl(): ?string
    {
        return $this->cover_image_path
            ? Storage::disk(config('filesystems.media_disk'))->url($this->cover_image_path)
            : null;
    }

    /**
     * Generate a slug from the title that no other post uses.
     */
    public static function uniqueSlugFor(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $suffix = 2;

        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
