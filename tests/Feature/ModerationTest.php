<?php

use App\Models\Item;
use App\Models\Listing;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('shows a private ban message across markets and restores trading at the deadline', function () {
    $this->freezeSecond();
    config(['market.enable_2005' => true, 'market.split_at' => now()->subHour()->toIso8601String()]);
    $admin = User::factory()->admin()->create(['discord_id' => '101']);
    $owner = User::factory()->create(['discord_id' => '102']);
    $owner->usernames()->create(['username' => 'merchant']);
    $admin->usernames()->create(['username' => 'merchant', 'world' => 2005]);
    $this->actingAs($admin)->get('/2004/users/merchant')->assertInertia(fn (Assert $page) => $page
        ->where('banUserId', $owner->id));
    $this->get('/2005/users/merchant')->assertInertia(fn (Assert $page) => $page
        ->where('banUserId', $admin->id));

    $this->post("/2004/admin/users/$owner->id/ban", [
        'duration_minutes' => 60,
        'banned_reason' => 'Please use accurate prices.',
    ])->assertRedirect();
    $this->get('/2004/admin/users?is_banned=1')->assertInertia(fn (Assert $page) => $page
        ->has('users.data', 1)->where('users.data.0.id', $owner->id));
    $this->actingAs($owner->fresh())->get('/2005')->assertInertia(fn (Assert $page) => $page
        ->where('user.is_banned', true)
        ->where('user.banned_reason', 'Please use accurate prices.')
        ->where('user.banned_until', now()->addHour()->toIso8601String()));
    $this->get('/2004/listings/create')->assertForbidden();
    $this->patch('/2004/bump')->assertForbidden();
    $this->patch('/2005/bump/expired')->assertForbidden();
    $this->post('/2005/listings/unpause')->assertForbidden();

    $this->travel(60)->minutes();
    $this->get('/2004/listings/create')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('user.is_banned', false)
        ->where('user.banned_reason', null)
        ->where('user.banned_until', null));
    $this->actingAs($admin)->get('/2004/admin/users?is_banned=1')->assertInertia(fn (Assert $page) => $page
        ->has('users.data', 0));
});

it('validates bans, keeps permanent bans active and clears the message when lifted', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();
    $url = "/admin/users/$user->id/ban";
    $this->actingAs($user)->post($url)->assertForbidden();
    $this->delete($url)->assertForbidden();
    $this->actingAs($admin)->postJson($url, [
        'duration_minutes' => -1, 'banned_reason' => str_repeat('a', 1001),
    ])->assertJsonValidationErrors(['duration_minutes', 'banned_reason']);
    $this->postJson($url, [])->assertJsonValidationErrors('duration_minutes');
    $this->post($url, ['duration_minutes' => null, 'banned_reason' => 'Private message'])->assertRedirect();
    $this->travel(30)->days();
    expect($user->fresh()->is_banned)->toBeTrue();
    $this->delete($url)->assertRedirect();
    $this->assertDatabaseHas('users', [
        'id' => $user->id, 'is_banned' => false, 'banned_at' => null, 'banned_until' => null, 'banned_reason' => null,
    ]);
});

it('allows only the owner and admins to remove completed trades from both histories', function (string $type, bool $asAdmin) {
    $owner = User::factory()->create();
    $this->actingAs($owner);
    $item = Item::where('slug', 'shark')->firstOrFail();
    $listing = Listing::factory()->create([
        'item_id' => $item->id, 'type' => $type, 'sold_at' => now(), 'username' => 'merchant',
    ]);
    $url = "/2004/listings/$listing->id";
    $this->actingAs(User::factory()->create())->get('/2004/sales')
        ->assertInertia(fn (Assert $page) => $page->where('listings.data.0.canManage', false));
    $this->get("$url/delete")->assertForbidden();
    $this->delete($url)->assertForbidden();

    $this->actingAs($asAdmin ? User::factory()->admin()->create() : $owner)
        ->get('/2004/sales')->assertInertia(fn (Assert $page) => $page
            ->where('listings.data.0.canManage', true)->where('listings.data.0.world', 2004));
    $this->get('/2004/items/shark')->assertInertia(fn (Assert $page) => $page
        ->where('soldListings.data.0.canManage', true));
    $this->delete($url)->assertRedirect();
    $this->assertSoftDeleted($listing);
    $this->get('/2004/sales')->assertInertia(fn (Assert $page) => $page->has('listings.data', 0));
    $this->get('/2004/items/shark')->assertInertia(fn (Assert $page) => $page->has('soldListings.data', 0));
})->with(['buy', 'sell'])->with([true, false]);
