<?php

namespace App\Http\Controllers\Admin;

use App\Actions\TransitionPublishable;
use App\Enums\PublishingTransition;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostTransitionController extends Controller
{
    /**
     * Move a post to another status.
     */
    public function store(Request $request, Post $post, PublishingTransition $transition, TransitionPublishable $transitionPublishable): RedirectResponse
    {
        $validated = $request->validate(['comment' => ['nullable', 'string', 'max:2000']]);

        $transitionPublishable($post, $transition, $request->user(), $validated['comment'] ?? null);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Post is now :status.', ['status' => strtolower($transition->to()->label())])]);

        return to_route('admin.news.show', $post);
    }
}
