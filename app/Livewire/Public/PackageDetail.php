<?php

namespace App\Livewire\Public;

use App\Enums\RoomType;
use App\Models\Package;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::public')]
class PackageDetail extends Component
{
    public Package $package;

    public string $selectedRoom = 'quad';

    public function mount(Package $package): void
    {
        $this->package = $package->load([
            'departures' => fn ($q) => $q->upcoming(),
            'itineraries',
        ]);
    }

    public function selectRoom(string $room): void
    {
        if (RoomType::tryFrom($room) !== null) {
            $this->selectedRoom = $room;
        }
    }

    public function render(): View
    {
        $roomEnum = RoomType::tryFrom($this->selectedRoom) ?? RoomType::Quad;

        return view('livewire.public.package-detail', [
            'roomEnum' => $roomEnum,
            'activePrice' => $this->package->priceForRoom($roomEnum),
            'roomTypes' => RoomType::cases(),
        ])->title($this->package->title);
    }
}
