<?php

use App\Models\NewsletterEdition;

it('dates editions before the current time, even when travelling in time', function () {
    $this->travelTo('2020-01-01 12:00:00');

    $editions = NewsletterEdition::factory()->count(20)->create();

    expect($editions)->each(fn ($edition) => $edition->sent_at->toBeLessThan(now()));
});
