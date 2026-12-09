<?php

namespace App\Actions\Travel;

use App\Enums\BookingStatus;
use App\Enums\CommissionStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Commission;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class VerifyPaymentAction
{
    public function approve(Payment $payment, User $verifier): Payment
    {
        return DB::transaction(function () use ($payment, $verifier): Payment {
            /** @var Payment $lockedPayment */
            $lockedPayment = Payment::query()
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($lockedPayment->status === PaymentStatus::Verified) {
                return $lockedPayment;
            }

            $lockedPayment->update([
                'status' => PaymentStatus::Verified,
                'verified_by' => $verifier->id,
                'verified_at' => now(),
            ]);

            /** @var Booking $booking */
            $booking = Booking::query()
                ->with('departure.package')
                ->lockForUpdate()
                ->findOrFail($lockedPayment->booking_id);

            $newPaidAmount = $booking->paid_amount + $lockedPayment->amount;

            $newBookingStatus = match (true) {
                $newPaidAmount >= $booking->total_amount => BookingStatus::PaidFull,
                $newPaidAmount >= $booking->dp_required => BookingStatus::DpPaid,
                default => $booking->status,
            };

            $booking->update([
                'paid_amount' => $newPaidAmount,
                'status' => $newBookingStatus,
            ]);

            if ($booking->agent_profile_id !== null && in_array($newBookingStatus, [BookingStatus::DpPaid, BookingStatus::PaidFull], true)) {
                $commissionAmount = $booking->departure->package->agent_commission_amount * $booking->pax_count;

                $existing = Commission::query()->where('booking_id', $booking->id)->first();
                if ($existing === null) {
                    Commission::query()->create([
                        'agent_profile_id' => $booking->agent_profile_id,
                        'booking_id' => $booking->id,
                        'amount' => $commissionAmount,
                        'status' => CommissionStatus::Approved,
                    ]);
                } elseif ($existing->status === CommissionStatus::Pending) {
                    $existing->update([
                        'status' => CommissionStatus::Approved,
                    ]);
                }
            }

            return $lockedPayment->fresh(['booking', 'verifier']) ?? $lockedPayment;
        });
    }

    public function reject(Payment $payment, User $verifier, ?string $reason = null): Payment
    {
        $payment->update([
            'status' => PaymentStatus::Rejected,
            'verified_by' => $verifier->id,
            'verified_at' => now(),
            'notes' => $reason ?: $payment->notes,
        ]);

        return $payment->fresh(['booking', 'verifier']) ?? $payment;
    }
}
