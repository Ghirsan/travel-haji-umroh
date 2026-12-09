<?php

namespace App\Livewire\Admin;

use App\Actions\Travel\MarkCommissionPaidAction;
use App\Models\AgentProfile;
use App\Models\Commission;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Manajemen Mitra & Komisi')]
class AgentManager extends Component
{
    public function markPaid(int $commissionId, MarkCommissionPaidAction $markPaid): void
    {
        $commission = Commission::query()->findOrFail($commissionId);
        $markPaid->execute($commission);

        Flux::toast(variant: 'success', text: 'Komisi mitra ditandai sudah cair.');
    }

    public function render(): View
    {
        $agents = AgentProfile::query()
            ->with(['user', 'bookings', 'commissions'])
            ->get();

        $commissions = Commission::query()
            ->with(['agentProfile.user', 'booking.departure.package'])
            ->latest()
            ->get();

        return view('livewire.admin.agent-manager', [
            'agents' => $agents,
            'commissions' => $commissions,
        ]);
    }
}
