<?php

use App\Models\SponsorEnquiry;

it('deletes closed enquiries after twelve months and keeps everything else', function () {
    $old = SponsorEnquiry::factory()->closed()->create(['closed_at' => now()->subMonths(12)->subDay()]);
    $recent = SponsorEnquiry::factory()->closed()->create(['closed_at' => now()->subMonths(11)]);
    $contacted = SponsorEnquiry::factory()->contacted()->create(['created_at' => now()->subYears(2)]);
    $new = SponsorEnquiry::factory()->create(['created_at' => now()->subYears(2)]);

    $this->artisan('model:prune', ['--model' => [SponsorEnquiry::class]])->assertSuccessful();

    $this->assertModelMissing($old);
    $this->assertModelExists($recent);
    $this->assertModelExists($contacted);
    $this->assertModelExists($new);
});
