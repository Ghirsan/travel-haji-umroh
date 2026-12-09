<?php

use App\Livewire\Demo\RoleSwitcher;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('role middleware enforces portal boundaries', function () {
    $jamaah = User::query()->where('email', 'jamaah@hajiumrahtravel.id')->firstOrFail();
    $mitra = User::query()->where('email', 'mitra@hajiumrahtravel.id')->firstOrFail();
    $admin = User::query()->where('email', 'admin@hajiumrahtravel.id')->firstOrFail();

    $this->actingAs($jamaah)->get(route('jamaah.dashboard'))->assertOk();
    $this->actingAs($jamaah)->get(route('mitra.dashboard'))->assertForbidden();
    $this->actingAs($jamaah)->get(route('admin.dashboard'))->assertForbidden();

    $this->actingAs($mitra)->get(route('mitra.dashboard'))->assertOk();
    $this->actingAs($mitra)->get(route('mitra.referrals'))->assertOk();
    $this->actingAs($mitra)->get(route('admin.dashboard'))->assertForbidden();

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    $this->actingAs($admin)->get(route('admin.packages'))->assertOk();
    $this->actingAs($admin)->get(route('admin.manifest'))->assertOk();
    $this->actingAs($admin)->get(route('admin.payments'))->assertOk();
    $this->actingAs($admin)->get(route('admin.agents'))->assertOk();
});

test('demo role switcher switches accounts when demo_mode is enabled and blocks when disabled', function () {
    config()->set('travel.demo_mode', true);

    Livewire::test(RoleSwitcher::class)
        ->call('switchTo', 'mitra')
        ->assertRedirect(route('mitra.dashboard'));

    expect(auth()->user()?->email)->toBe('mitra@hajiumrahtravel.id');

    config()->set('travel.demo_mode', false);

    Livewire::test(RoleSwitcher::class)
        ->call('switchTo', 'admin')
        ->assertForbidden();
});
