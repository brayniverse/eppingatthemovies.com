<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublishingStatus;
use App\Models\Post;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * Drafts only need a title. The slug is locked once the post has been approved,
     * so links that have been shared keep working.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $post = $this->route('post');
        $requiredOnceSubmitted = Rule::requiredIf(fn () => $post instanceof Post && $post->status !== PublishingStatus::Draft);

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                Rule::excludeIf(fn () => $post instanceof Post && $post->hasBeenApproved()),
                'nullable',
                'string',
                'max:255',
                'alpha_dash:ascii',
                Rule::unique(Post::class)->ignore($post),
            ],
            'summary' => ['nullable', 'string', 'max:300'],
            'content' => [$requiredOnceSubmitted, 'nullable', 'string', 'max:50000'],
            'visible_after' => ['nullable', 'date'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_cover_image' => ['boolean'],
        ];
    }

    /**
     * Get the validated data as post attributes, with the announce date converted from UK time to UTC.
     *
     * @return array<string, mixed>
     */
    public function postAttributes(): array
    {
        $attributes = $this->safe()->only(['title', 'summary', 'content']);

        $attributes['visible_after'] = $this->filled('visible_after')
            ? Carbon::parse($this->validated('visible_after'), config('app.display_timezone'))->utc()
            : null;

        if ($this->has('slug') && $this->validated('slug') !== null) {
            $attributes['slug'] = $this->validated('slug');
        }

        return $attributes;
    }
}
