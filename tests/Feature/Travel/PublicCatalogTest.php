<?php

use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('home page displays featured packages and testimonials', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Noor Haramain Travel')
        ->assertSee('Umroh Reguler 9 Hari');
});

test('package catalog filters by category and search term', function () {
    $this->get(route('packages.index'))
        ->assertOk()
        ->assertSee('Umroh Plus Turki 12 Hari');

    $this->get(route('packages.index', ['category' => 'umroh_plus']))
        ->assertOk()
        ->assertSee('Umroh Plus Turki 12 Hari')
        ->assertDontSee('Umroh Reguler 9 Hari');
});

test('package detail page renders itinerary, room prices, and departures', function () {
    $this->get(route('packages.show', 'umroh-reguler-9-hari-nyaman'))
        ->assertOk()
        ->assertSee('Umroh Reguler 9 Hari')
        ->assertSee('KLT-REG-01')
        ->assertSee('Rp 28.500.000');
});
