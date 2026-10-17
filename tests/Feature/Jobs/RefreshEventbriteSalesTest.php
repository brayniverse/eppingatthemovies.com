<?php

use App\Jobs\RefreshEventbriteSales;
use App\Models\Screening;

it('stores the number of tickets sold across ticket classes', function () {
    $this->freezeSecond();
    fakeEventbrite(['GET events/1001/ticket_classes/' => ['ticket_classes' => [
        ['id' => '2001', 'name' => 'Adult', 'quantity_sold' => 40],
        ['id' => '2002', 'name' => 'Child', 'quantity_sold' => 12],
    ]]]);
    $screening = Screening::factory()->onEventbrite()->create();

    RefreshEventbriteSales::dispatchSync($screening);

    expect($screening->fresh())
        ->eventbrite_tickets_sold->toBe(52)
        ->eventbrite_sales_counted_at->toEqual(now());
});
