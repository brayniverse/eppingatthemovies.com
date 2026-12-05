<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('every page links the site icons, manifest and theme colour', function () {
    $this->get(route('home'))
        ->assertSee('<link rel="icon" href="/favicon.ico" sizes="any">', false)
        ->assertSee('<link rel="icon" href="/favicon.svg" type="image/svg+xml">', false)
        ->assertSee('<link rel="apple-touch-icon" href="/apple-touch-icon.png">', false)
        ->assertSee('<link rel="manifest" href="/site.webmanifest">', false)
        ->assertSee('<meta name="theme-color" content="#6b2450">', false);
});

test('every file the head and manifest point to exists in public', function () {
    $manifest = json_decode(file_get_contents(public_path('site.webmanifest')), true, flags: JSON_THROW_ON_ERROR);

    $icons = [
        'favicon.ico',
        'favicon.svg',
        'apple-touch-icon.png',
        ...array_map(fn (array $icon): string => ltrim($icon['src'], '/'), $manifest['icons']),
    ];

    expect($manifest['icons'])->not->toBeEmpty();
    foreach ($icons as $icon) {
        expect(public_path($icon))->toBeFile();
    }
});
