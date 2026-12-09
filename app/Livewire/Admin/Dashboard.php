<?php

namespace App\Livewire\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Departure;
use App\Models\Payment;
use App\Models\Pilgrim;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Dashboard Admin Travel')]
class Dashboard extends Component
{
    public function render(): View
    {
        $totalPilgrims = Pilgrim::query()
            ->whereHas('booking', fn ($q) => $q->where('status', '!=', BookingStatus::Cancelled))
            ->count();

        $verifiedRevenue = (int) Payment::query()
            ->where('status', PaymentStatus::Verified)
            ->sum('amount');

        $pendingPaymentsCount = Payment::query()
            ->where('status', PaymentStatus::Pending)
            ->count();

        $upcomingDepartures = Departure::query()
            ->with('package')
            ->upcoming()
            ->take(5)
            ->get();

        $recentBookings = Booking::query()
            ->with(['user', 'departure.package', 'agentProfile.user'])
            ->latest()
            ->take(6)
            ->get();

        return view('livewire.admin.dashboard', [
            'totalPilgrims' => $totalPilgrims,
            'verifiedRevenue' => $verifiedRevenue,
            'pendingPaymentsCount' => $pendingPaymentsCount,
            'activeDeparturesCount' => Departure::query()->upcoming()->count(),
            'upcomingDepartures' => $upcomingDepartures,
            'recentBookings' => $recentBookings,
        ]);
    }
}
