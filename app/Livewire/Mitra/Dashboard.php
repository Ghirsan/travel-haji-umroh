<?php

namespace App\Livewire\Mitra;

use App\Enums\CommissionStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Dashboard Mitra / Agen')]
class Dashboard extends Component
{
    public function render(): View
    {
        $user = Auth::user();
        abort_if($user === null, 403);

        $agent = $user->agentProfile()->with([
            'bookings.departure.package',
            'bookings.commission',
            'commissions',
        ])->firstOrFail();

        $totalPaxReferred = (int) $agent->bookings->sum('pax_count');
        $pendingCommission = (int) $agent->commissions->where('status', CommissionStatus::Pending)->sum('amount');
        $approvedCommission = (int) $agent->commissions->where('status', CommissionStatus::Approved)->sum('amount');
        $paidCommission = (int) $agent->commissions->where('status', CommissionStatus::Paid)->sum('amount');

        return view('livewire.mitra.dashboard', [
            'agent' => $agent,
            'referralUrl' => route('packages.index', ['ref' => $agent->referral_code]),
            'totalPaxReferred' => $totalPaxReferred,
            'pendingCommission' => $pendingCommission,
            'approvedCommission' => $approvedCommission,
            'paidCommission' => $paidCommission,
            'recentBookings' => $agent->bookings->sortByDesc('created_at')->take(5),
        ]);
    }
}
