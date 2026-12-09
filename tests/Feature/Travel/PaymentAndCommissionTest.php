<?php

use App\Enums\BookingStatus;
use App\Enums\CommissionStatus;
use App\Enums\PaymentStatus;
use App\Livewire\Admin\AgentManager;
use App\Livewire\Admin\PaymentVerification;
use App\Livewire\Jamaah\Dashboard as JamaahDashboard;
use App\Models\Booking;
use App\Models\Commission;
use App\Models\Payment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('jamaah can submit payment proof and toggle document checklist', function () {
    $jamaah = User::query()->where('email', 'jamaah@hajiumrahtravel.id')->firstOrFail();
    $booking = Booking::query()->where('booking_code', 'HUT-202612-DEMO')->firstOrFail();
    $pilgrim = $booking->pilgrims()->firstOrFail();

    $this->actingAs($jamaah);

    Livewire::test(JamaahDashboard::class)
        ->call('openPaymentModal', $booking->id)
        ->set('paymentAmount', 15000000)
        ->set('bankName', 'Bank Syariah Indonesia (BSI)')
        ->set('senderName', 'Budi Santoso')
        ->call('submitPayment')
        ->call('toggleDocument', $pilgrim->id, 'vaksin');

    expect(Payment::query()->where('booking_id', $booking->id)->where('amount', 15000000)->exists())->toBeTrue();
    expect($pilgrim->fresh()?->document_checklist['vaksin'])->toBeTrue();
});

test('admin payment verification updates booking balance and approves mitra commission', function () {
    $admin = User::query()->where('email', 'admin@hajiumrahtravel.id')->firstOrFail();
    $booking = Booking::query()->where('booking_code', 'HUT-202612-4410')->firstOrFail();
    $pendingPayment = Payment::query()->where('booking_id', $booking->id)->where('status', PaymentStatus::Pending)->firstOrFail();

    $this->actingAs($admin);

    Livewire::test(PaymentVerification::class)
        ->call('approve', $pendingPayment->id);

    expect($pendingPayment->fresh()?->status)->toBe(PaymentStatus::Verified)
        ->and($booking->fresh()?->status)->toBe(BookingStatus::DpPaid)
        ->and($booking->fresh()?->paid_amount)->toBe($pendingPayment->amount);

    $commission = Commission::query()->where('booking_id', $booking->id)->first();
    expect($commission)->not->toBeNull()
        ->and($commission?->status)->toBe(CommissionStatus::Approved)
        ->and($commission?->amount)->toBe($booking->departure->package->agent_commission_amount * $booking->pax_count);

    Livewire::test(AgentManager::class)
        ->call('markPaid', $commission->id);

    expect($commission->fresh()?->status)->toBe(CommissionStatus::Paid);
});
