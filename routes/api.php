<?php

use App\Http\Controllers\Api\MarketingScreeningController;
use App\Http\Middleware\EnsureMarketingToken;
use Illuminate\Support\Facades\Route;

Route::middleware([EnsureMarketingToken::class, 'throttle:60,1'])->prefix('marketing')->name('api.marketing.')->group(function () {
    Route::get('screenings', [MarketingScreeningController::class, 'index'])->name('screenings.index');
    Route::get('screenings/{screening}', [MarketingScreeningController::class, 'show'])->name('screenings.show');
});
