<?php

use App\Models\VolunteerApplication;

it('deletes declined applications after six months and keeps everything else', function () {
    $old = VolunteerApplication::factory()->declined()->create(['decided_at' => now()->subMonths(6)->subDay()]);
    $recent = VolunteerApplication::factory()->declined()->create(['decided_at' => now()->subMonths(5)]);
    $approved = VolunteerApplication::factory()->approved()->create(['decided_at' => now()->subYear()]);
    $pending = VolunteerApplication::factory()->create(['created_at' => now()->subYear()]);

    $this->artisan('model:prune', ['--model' => [VolunteerApplication::class]])->assertSuccessful();

    $this->assertModelMissing($old);
    $this->assertModelExists($recent);
    $this->assertModelExists($approved);
    $this->assertModelExists($pending);
});
