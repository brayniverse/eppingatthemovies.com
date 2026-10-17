<?php

use App\Enums\Permission;
use App\Models\User;
use App\Notifications\UserInvited;
use Illuminate\Support\Facades\Notification;

it('emails an invitation and records when it was sent', function () {
    Notification::fake();
    $this->freezeTime();
    $user = User::factory()->withoutPassword()->create();

    $this->actingAs(userWithPermissions(Permission::UsersManage))
        ->from(route('admin.users.edit', $user))
        ->post(route('admin.users.invitation.store', $user))
        ->assertRedirect(route('admin.users.edit', $user));

    Notification::assertSentTo($user, UserInvited::class);
    expect($user->fresh()->invited_at->toDateTimeString())->toBe(now()->toDateTimeString());
});

it('returns 403 for a user who has already set a password', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs(userWithPermissions(Permission::UsersManage))
        ->post(route('admin.users.invitation.store', $user))
        ->assertForbidden();

    Notification::assertNothingSent();
});

it('returns 403 to users who can only view users', function () {
    $this->actingAs(userWithPermissions(Permission::UsersView))
        ->post(route('admin.users.invitation.store', User::factory()->withoutPassword()->create()))
        ->assertForbidden();
});
