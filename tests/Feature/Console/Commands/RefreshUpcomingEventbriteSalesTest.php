<?php

use App\Jobs\RefreshEventbriteSales;
use App\Models\Screening;
use Illuminate\Support\Facades\Queue;

it('queues recounts for upcoming screenings on sale', function () {
    Queue::fake([RefreshEventbriteSales::class]);
    fakeEventbrite();
    $onSale = Screening::factory()->onEventbrite()->create(['eventbrite_published_at' => now()]);
    Screening::factory()->onEventbrite('1002')->create();
    Screening::factory()->onEventbrite('1003')->past()->create(['eventbrite_published_at' => now()]);
    Screening::factory()->onEventbrite('1004')->cancelled()->create(['eventbrite_published_at' => now()]);

    $this->artisan('eventbrite:refresh-sales')->assertSuccessful();

    Queue::assertPushedTimes(RefreshEventbriteSales::class, 1);
    Queue::assertPushed(RefreshEventbriteSales::class, fn (RefreshEventbriteSales $job) => $job->screening->is($onSale));
});
