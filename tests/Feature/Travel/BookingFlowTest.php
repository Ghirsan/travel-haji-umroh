<?php

use App\Enums\BookingStatus;
use App\Enums\RoomType;
use App\Livewire\Booking\BookingWizard;
use App\Models\Booking;
use App\Models\Departure;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('referral query parameter is captured in session', function () {
    $this->get(route('packages.index', ['ref' => 'MITRA-AHMAD']))
        ->assertOk()
        ->assertSessionHas('referral_code', 'MITRA-AHMAD');
});

test('guest can complete 3-step booking wizard and seat quota decrements', function () {
    $departure = Departure::query()->where('kloter_code', 'KLT-REG-01')->firstOrFail();
    $initialRemaining = $departure->remainingSeats();

    Livewire::withQueryParams(['room' => 'triple'])
        ->test(BookingWizard::class, ['departure' => $departure])
        ->set('paxCount', 2)
        ->call('nextStep')
        ->assertSet('step', 2)
        ->set('accountName', 'Zainal Abidin')
        ->set('accountEmail', 'zainal@example.id')
        ->set('contactPhone', '081233344455')
        ->set('referralCode', 'MITRA-AHMAD')
        ->set('pilgrims.0.full_name', 'Zainal Abidin')
        ->set('pilgrims.0.nik', '3174011111800001')
        ->set('pilgrims.0.gender', 'Laki-laki')
        ->set('pilgrims.1.full_name', 'Fatimah Azzahra')
        ->set('pilgrims.1.nik', '3174012222820002')
        ->set('pilgrims.1.gender', 'Perempuan')
        ->call('submitBooking')
        ->assertSet('step', 3);

    $booking = Booking::query()->where('contact_phone', '081233344455')->firstOrFail();

    expect($booking->pax_count)->toBe(2)
        ->and($booking->room_type)->toBe(RoomType::Triple)
        ->and($booking->total_amount)->toBe($departure->package->price_triple * 2)
        ->and($booking->status)->toBe(BookingStatus::PendingDp)
        ->and($booking->agentProfile?->referral_code)->toBe('MITRA-AHMAD')
        ->and($booking->pilgrims()->count())->toBe(2);

    expect($departure->fresh()?->remainingSeats())->toBe($initialRemaining - 2);
});

test('public booking tracker locates booking by booking code', function () {
    $this->get(route('booking.track', ['code' => 'NHT-202612-DEMO']))
        ->assertOk()
        ->assertSee('NHT-202612-DEMO')
        ->assertSee('Budi Santoso');
});
