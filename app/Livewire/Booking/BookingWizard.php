<?php

namespace App\Livewire\Booking;

use App\Actions\Travel\CreateBookingAction;
use App\Enums\RoomType;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Departure;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::public')]
#[Title('Pendaftaran Paket Umroh & Haji')]
class BookingWizard extends Component
{
    public Departure $departure;

    public int $step = 1;

    #[Url(as: 'room')]
    public string $roomType = 'quad';

    public int $paxCount = 1;

    public string $accountName = '';

    public string $accountEmail = '';

    public string $contactPhone = '';

    public string $referralCode = '';

    public string $notes = '';

    /** @var array<int, array{full_name: string, nik: string, gender: string, passport_number: string, phone: string}> */
    public array $pilgrims = [];

    public ?string $createdBookingCode = null;

    public function mount(Departure $departure): void
    {
        $this->departure = $departure->load('package');

        if (RoomType::tryFrom($this->roomType) === null) {
            $this->roomType = RoomType::Quad->value;
        }

        if (Auth::check()) {
            $user = Auth::user();
            if ($user !== null) {
                $this->accountName = $user->name;
                $this->accountEmail = $user->email;
                $this->contactPhone = (string) ($user->phone ?? '');
            }
        }

        $this->referralCode = (string) session('referral_code', '');
        $this->syncPilgrimsArray();
    }

    public function updatedPaxCount(): void
    {
        $max = max(1, min(10, $this->departure->remainingSeats()));
        $this->paxCount = max(1, min($max, $this->paxCount));
        $this->syncPilgrimsArray();
    }

    public function incrementPax(): void
    {
        $max = max(1, min(10, $this->departure->remainingSeats()));
        if ($this->paxCount < $max) {
            $this->paxCount++;
            $this->syncPilgrimsArray();
        }
    }

    public function decrementPax(): void
    {
        if ($this->paxCount > 1) {
            $this->paxCount--;
            $this->syncPilgrimsArray();
        }
    }

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $max = max(1, min(10, $this->departure->remainingSeats()));
            $this->validate([
                'roomType' => ['required', 'in:quad,triple,double'],
                'paxCount' => ['required', 'integer', 'min:1', 'max:'.$max],
            ]);
            $this->syncPilgrimsArray();
            $this->step = 2;
        }
    }

    public function previousStep(): void
    {
        if ($this->step === 2) {
            $this->step = 1;
        }
    }

    public function submitBooking(CreateBookingAction $createBooking): void
    {
        $rules = [
            'contactPhone' => ['required', 'string', 'min:8', 'max:25'],
            'referralCode' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:500'],
            'pilgrims' => ['required', 'array', 'min:1'],
            'pilgrims.*.full_name' => ['required', 'string', 'min:3', 'max:120'],
            'pilgrims.*.nik' => ['required', 'string', 'min:10', 'max:32'],
            'pilgrims.*.gender' => ['required', 'in:Laki-laki,Perempuan'],
            'pilgrims.*.passport_number' => ['nullable', 'string', 'max:30'],
            'pilgrims.*.phone' => ['nullable', 'string', 'max:25'],
        ];

        if (! Auth::check()) {
            $rules['accountName'] = ['required', 'string', 'min:3', 'max:120'];
            $rules['accountEmail'] = ['required', 'email', 'max:150'];
        }

        $this->validate($rules);

        $user = Auth::user();
        if ($user === null) {
            $existing = User::query()->where('email', Str::lower(trim($this->accountEmail)))->first();
            if ($existing !== null) {
                $user = $existing;
            } else {
                $user = User::query()->create([
                    'name' => $this->accountName,
                    'email' => Str::lower(trim($this->accountEmail)),
                    'phone' => $this->contactPhone,
                    'role' => UserRole::Jamaah,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ]);
            }
            Auth::login($user);
        }

        $roomEnum = RoomType::from($this->roomType);

        $booking = $createBooking->execute(
            user: $user,
            departure: $this->departure,
            roomType: $roomEnum,
            pilgrimsData: $this->pilgrims,
            contactPhone: $this->contactPhone,
            referralCode: $this->referralCode ?: null,
            notes: $this->notes ?: null,
        );

        $this->createdBookingCode = $booking->booking_code;
        $this->step = 3;
    }

    private function syncPilgrimsArray(): void
    {
        $current = count($this->pilgrims);
        if ($current < $this->paxCount) {
            for ($i = $current; $i < $this->paxCount; $i++) {
                $this->pilgrims[] = [
                    'full_name' => $i === 0 ? $this->accountName : '',
                    'nik' => '',
                    'gender' => 'Laki-laki',
                    'passport_number' => '',
                    'phone' => '',
                ];
            }
        } elseif ($current > $this->paxCount) {
            $this->pilgrims = array_slice($this->pilgrims, 0, $this->paxCount);
        }
    }

    public function render(): View
    {
        $roomEnum = RoomType::tryFrom($this->roomType) ?? RoomType::Quad;
        $unitPrice = $this->departure->package->priceForRoom($roomEnum);
        $totalAmount = $unitPrice * $this->paxCount;
        $dpRequired = $this->departure->package->dp_amount * $this->paxCount;

        $createdBooking = $this->createdBookingCode
            ? Booking::query()->with(['departure.package', 'pilgrims'])->where('booking_code', $this->createdBookingCode)->first()
            : null;

        return view('livewire.booking.booking-wizard', [
            'roomTypes' => RoomType::cases(),
            'roomEnum' => $roomEnum,
            'unitPrice' => $unitPrice,
            'totalAmount' => $totalAmount,
            'dpRequired' => $dpRequired,
            'createdBooking' => $createdBooking,
        ]);
    }
}
