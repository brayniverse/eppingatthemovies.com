<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screening;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ScreeningEventbriteSyncController extends Controller
{
    /**
     * Queue another sync of the screening to Eventbrite, such as after a failure.
     */
    public function store(Screening $screening): RedirectResponse
    {
        $screening->queueEventbriteSync();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Eventbrite sync queued.')]);

        return to_route('admin.programme.show', $screening);
    }
}
