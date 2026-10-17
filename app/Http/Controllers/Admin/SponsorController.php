<?php

namespace App\Http\Controllers\Admin;

use App\Actions\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SponsorRequest;
use App\Models\Sponsor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SponsorController extends Controller
{
    public function __construct(private StoreUploadedImage $storeUploadedImage) {}

    /**
     * List sponsors in the order they appear on the homepage.
     */
    public function index(): Response
    {
        return Inertia::render('admin/sponsors/index', [
            'sponsors' => Sponsor::ordered()->get()->map(fn (Sponsor $sponsor) => [
                'id' => $sponsor->id,
                'name' => $sponsor->name,
                'category' => $sponsor->category,
                'logo_url' => $sponsor->logoUrl(),
                'is_visible' => $sponsor->is_visible,
            ]),
        ]);
    }

    /**
     * Show the form for adding a sponsor.
     */
    public function create(): Response
    {
        return Inertia::render('admin/sponsors/create');
    }

    /**
     * Add a sponsor to the end of the list.
     */
    public function store(SponsorRequest $request): RedirectResponse
    {
        Sponsor::create([
            ...$request->safe()->only(['name', 'category', 'website_url']),
            'is_visible' => $request->boolean('is_visible'),
            'logo_path' => $request->hasFile('logo') ? ($this->storeUploadedImage)($request->file('logo'), 'sponsors', 600) : null,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Sponsor added.')]);

        return to_route('admin.sponsors.index');
    }

    /**
     * Show the form for editing a sponsor.
     */
    public function edit(Sponsor $sponsor): Response
    {
        return Inertia::render('admin/sponsors/edit', [
            'sponsor' => [
                ...$sponsor->only(['id', 'name', 'category', 'website_url', 'is_visible']),
                'logo_url' => $sponsor->logoUrl(),
            ],
        ]);
    }

    /**
     * Update a sponsor.
     */
    public function update(SponsorRequest $request, Sponsor $sponsor): RedirectResponse
    {
        $sponsor->fill([
            ...$request->safe()->only(['name', 'category', 'website_url']),
            'is_visible' => $request->boolean('is_visible'),
        ]);

        if ($request->hasFile('logo') || $request->boolean('remove_logo')) {
            $this->deleteLogo($sponsor);
            $sponsor->logo_path = $request->hasFile('logo') ? ($this->storeUploadedImage)($request->file('logo'), 'sponsors', 600) : null;
        }

        $sponsor->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Sponsor updated.')]);

        return to_route('admin.sponsors.index');
    }

    /**
     * Move a sponsor up or down the list.
     */
    public function move(Request $request, Sponsor $sponsor): RedirectResponse
    {
        $sponsor->move($request->validate(['direction' => ['required', 'in:up,down']])['direction'] === 'up' ? -1 : 1);

        return back();
    }

    /**
     * Remove a sponsor and their logo.
     */
    public function destroy(Sponsor $sponsor): RedirectResponse
    {
        $this->deleteLogo($sponsor);
        $sponsor->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Sponsor removed.')]);

        return to_route('admin.sponsors.index');
    }

    private function deleteLogo(Sponsor $sponsor): void
    {
        if ($sponsor->logo_path) {
            Storage::disk(config('filesystems.media_disk'))->delete($sponsor->logo_path);
        }
    }
}
