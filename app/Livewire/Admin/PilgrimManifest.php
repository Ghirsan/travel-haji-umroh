<?php

namespace App\Livewire\Admin;

use App\Models\Departure;
use App\Models\Pilgrim;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Manifest Jamaah')]
class PilgrimManifest extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $departureId = '';

    public function render(): View
    {
        $query = Pilgrim::query()
            ->with(['booking.departure.package', 'booking.user']);

        if (filled($this->departureId)) {
            $query->whereHas('booking', fn (Builder $q) => $q->where('departure_id', (int) $this->departureId));
        }

        if (filled($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function (Builder $q) use ($term): void {
                $q->where('full_name', 'like', $term)
                    ->orWhere('nik', 'like', $term)
                    ->orWhere('passport_number', 'like', $term)
                    ->orWhereHas('booking', fn (Builder $bq) => $bq->where('booking_code', 'like', $term));
            });
        }

        return view('livewire.admin.pilgrim-manifest', [
            'pilgrims' => $query->latest()->get(),
            'departures' => Departure::query()->with('package')->orderBy('departure_date')->get(),
        ]);
    }
}
