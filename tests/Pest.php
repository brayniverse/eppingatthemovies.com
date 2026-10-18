<?php

use App\Enums\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\ResponseSequence;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission as PermissionModel;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature', 'Browser');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * Create a user holding the given permissions through a dedicated role.
 */
function userWithPermissions(Permission ...$permissions): User
{
    return User::factory()->create()->assignRole(roleWithPermissions(...$permissions));
}

/**
 * Create a role granting the given permissions.
 */
function roleWithPermissions(Permission ...$permissions): Role
{
    $role = Role::create(['name' => fake()->unique()->jobTitle()]);

    foreach ($permissions as $permission) {
        $role->givePermissionTo(PermissionModel::findOrCreate($permission->value));
    }

    return $role;
}

/**
 * Configure Eventbrite credentials and fake its API, answering each "METHOD path" with its
 * response. Paths are relative to the API root; other hosts are keyed by their full URL.
 * Any request without a response fails.
 *
 * @param  array<string, mixed>  $responses  arrays become JSON responses; sequences answer in turn
 */
function fakeEventbrite(array $responses = []): void
{
    config(['services.eventbrite.token' => 'test-token', 'services.eventbrite.organization_id' => '42']);

    Http::preventStrayRequests();
    Http::fake(function (Request $request) use ($responses) {
        $response = $responses[$request->method().' '.eventbritePath($request)] ?? null;

        return match (true) {
            is_array($response) => Http::response($response),
            $response instanceof ResponseSequence => $response($request),
            default => $response,
        };
    });
}

/**
 * Get the requests sent to an Eventbrite path with the given method.
 *
 * @return Collection<int, Request>
 */
function sentToEventbrite(string $method, string $path): Collection
{
    return Http::recorded(fn (Request $request) => $request->method() === $method && eventbritePath($request) === $path)
        ->map(fn (array $exchange) => $exchange[0])
        ->values();
}

function eventbritePath(Request $request): string
{
    return Str::after(Str::before($request->url(), '?'), 'https://www.eventbriteapi.com/v3/');
}

/**
 * Configure Mailchimp credentials and fake its API, answering each "METHOD path" with its
 * response. Paths are relative to the API root. Any request without a response fails.
 *
 * @param  array<string, mixed>  $responses  arrays become JSON responses; sequences answer in turn
 */
function fakeMailchimp(array $responses = []): void
{
    config([
        'services.mailchimp.key' => 'test-key-us21',
        'services.mailchimp.audience_id' => 'audience1',
        'services.mailchimp.folder_id' => 'folder1',
    ]);

    Http::preventStrayRequests();
    Http::fake(function (Request $request) use ($responses) {
        $response = $responses[$request->method().' '.mailchimpPath($request)] ?? null;

        return match (true) {
            is_array($response) => Http::response($response),
            $response instanceof ResponseSequence => $response($request),
            default => $response,
        };
    });
}

/**
 * Get the requests sent to a Mailchimp path with the given method.
 *
 * @return Collection<int, Request>
 */
function sentToMailchimp(string $method, string $path): Collection
{
    return Http::recorded(fn (Request $request) => $request->method() === $method && mailchimpPath($request) === $path)
        ->map(fn (array $exchange) => $exchange[0])
        ->values();
}

function mailchimpPath(Request $request): string
{
    return Str::after(Str::before($request->url(), '?'), 'https://us21.api.mailchimp.com/3.0/');
}
