<?php

use Illuminate\Support\Facades\File;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the information pages', function (string $route) {
    $this->get(route($route))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($route));
})->with(['about', 'faq', 'visit']);

it('has no placeholder copy on public pages', function () {
    $files = [
        ...File::allFiles(resource_path('js/content')),
        ...File::allFiles(resource_path('js/pages/films')),
        ...File::allFiles(resource_path('js/pages/news')),
        ...File::allFiles(resource_path('js/pages/volunteer')),
        ...array_map(fn (string $page) => new SplFileInfo(resource_path("js/pages/{$page}.tsx")), ['welcome', 'whats-on', 'about', 'faq', 'visit', 'sponsor']),
        new SplFileInfo(resource_path('js/components/public-layout.tsx')),
        new SplFileInfo(resource_path('js/components/screening-details.tsx')),
    ];

    $withPlaceholders = collect($files)
        ->filter(fn (SplFileInfo $file) => str_contains(File::get($file->getPathname()), 'TODO'))
        ->map(fn (SplFileInfo $file) => str_replace(base_path().'/', '', $file->getPathname()))
        ->values()
        ->all();

    expect($withPlaceholders)->toBe([]);
});
