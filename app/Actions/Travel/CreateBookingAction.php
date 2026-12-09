<?php

namespace App\Actions\Travel;

use App\Enums\BookingStatus;
use App\Enums\DepartureStatus;
use App\Enums\RoomType;
use App\Models\AgentProfile;
use App\Models\Booking;
use App\Models\Departure;
use App\Models\Pilgrim;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateBookingAction
{
    /**
     * @param  array<int, array{full_name: string, nik: string, gender: string, passport_number?: ?string, phone?: ?string}>  $pilgrimsData
     */
    public function execute(
        User $user,
        Departure $departure,
        RoomType $roomType,
        array $pilgrimsData,
        string $contactPhone,
        ?string $referralCode = null,
        ?string $notes = null,
    ): Booking {
        $paxCount = count($pilgrimsData);

        if ($paxCount < 1) {
            throw ValidationException::withMessages([
                'pilgrims' => 'Minimal harus ada 1 data jamaah.',
            ]);
        }

        return DB::transaction(function () use ($user, $departure, $roomType, $pilgrimsData, $paxCount, $contactPhone, $referralCode, $notes): Booking {
            /** @var Departure $lockedDeparture */
            $lockedDeparture = Departure::query()
                ->with('package')
                ->lockForUpdate()
                ->findOrFail($departure->id);

            if (! $lockedDeparture->isBookable() || $lockedDeparture->remainingSeats() < $paxCount) {
                throw ValidationException::withMessages([
                    'departure' => 'Maaf, sisa kursi pada kloter ini tidak mencukupi untuk jumlah jamaah yang dipilih.',
                ]);
            }

            $agent = null;
            if (filled($referralCode)) {
                $agent = AgentProfile::query()
                    ->where('referral_code', strtoupper(trim((string) $referralCode)))
                    ->where('is_active', true)
                    ->first();
            }

            $package = $lockedDeparture->package;
            $unitPrice = $package->priceForRoom($roomType);
            $totalAmount = $unitPrice * $paxCount;
            $dpRequired = $package->dp_amount * $paxCount;

            $booking = Booking::query()->create([
                'booking_code' => $this->generateUniqueCode(),
                'user_id' => $user->id,
                'departure_id' => $lockedDeparture->id,
                'agent_profile_id' => $agent?->id,
                'room_type' => $roomType,
                'pax_count' => $paxCount,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'dp_required' => $dpRequired,
                'paid_amount' => 0,
                'status' => BookingStatus::PendingDp,
                'contact_phone' => $contactPhone,
                'notes' => $notes,
            ]);

            foreach ($pilgrimsData as $pilgrim) {
                Pilgrim::query()->create([
                    'booking_id' => $booking->id,
                    'full_name' => $pilgrim['full_name'],
                    'nik' => $pilgrim['nik'],
                    'passport_number' => $pilgrim['passport_number'] ?? null,
                    'gender' => $pilgrim['gender'],
                    'phone' => $pilgrim['phone'] ?? $contactPhone,
                    'document_checklist' => Pilgrim::defaultDocumentChecklist(),
                ]);
            }

            $newSeatsTaken = $lockedDeparture->seats_taken + $paxCount;
            $remaining = max(0, $lockedDeparture->quota - $newSeatsTaken);

            $newStatus = match (true) {
                $remaining === 0 => DepartureStatus::Full,
                $remaining <= 5 => DepartureStatus::AlmostFull,
                default => DepartureStatus::Open,
            };

            $lockedDeparture->update([
                'seats_taken' => $newSeatsTaken,
                'status' => $newStatus,
            ]);

            return $booking->load(['departure.package', 'pilgrims', 'agentProfile.user']);
        });
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = 'NHT-'.now()->format('Ym').'-'.Str::upper(Str::random(4));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }
}
