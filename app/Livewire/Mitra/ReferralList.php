<?php

namespace App\Livewire\Mitra;

use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Daftar Jamaah Referral')]
class ReferralList extends Component
{
    #[Url]
    public string $search = '';

    public function render(): View
    {
        $user = Auth::user();
        abort_if($user === null, 403);

        $agent = $user->agentProfile()->firstOrFail();

        $query = Booking::query()
            ->with(['user', 'departure.package', 'commission'])
            ->where('agent_profile_id', $agent->id)
            ->latest();

        if (filled($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function (Builder $q) use ($term): void {
                $q->where('booking_code', 'like', $term)
                    ->orWhereHas('user', fn (Builder $uq) => $uq->where('name', 'like', $term));
            });
        }

        return view('livewire.mitra.referral-list', [
            'agent' => $agent,
            'bookings' => $query->get(),
        ]);
    }
}
