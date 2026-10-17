<?php

namespace App\Http\Controllers\Admin;

use App\Actions\TransitionPublishable;
use App\Enums\PublishingTransition;
use App\Http\Controllers\Controller;
use App\Models\Screening;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ScreeningTransitionController extends Controller
{
    /**
     * Move a screening to another status.
     */
    public function store(Request $request, Screening $screening, PublishingTransition $transition, TransitionPublishable $transitionPublishable): RedirectResponse
    {
        $validated = $request->validate(['comment' => ['nullable', 'string', 'max:2000']]);

        $transitionPublishable($screening, $transition, $request->user(), $validated['comment'] ?? null);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Screening is now :status.', ['status' => strtolower($transition->to()->label())])]);

        return to_route('admin.programme.show', $screening);
    }
}
