<?php

namespace App\Livewire\Public;

use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::public')]
#[Title('Cek Status Booking')]
class BookingTracker extends Component
{
    #[Url]
    public string $code = '';

    public bool $searched = false;

    public function mount(): void
    {
        if (filled($this->code)) {
            $this->searched = true;
        }
    }

    public function findBooking(): void
    {
        $this->code = strtoupper(trim($this->code));
        $this->searched = true;
    }

    public function useDemoCode(string $demoCode): void
    {
        $this->code = $demoCode;
        $this->searched = true;
    }

    public function render(): View
    {
        $booking = null;
        if ($this->searched && filled($this->code)) {
            $booking = Booking::query()
                ->with(['departure.package', 'pilgrims', 'payments'])
                ->where('booking_code', strtoupper(trim($this->code)))
                ->first();
        }

        return view('livewire.public.booking-tracker', [
            'booking' => $booking,
        ]);
    }
}
