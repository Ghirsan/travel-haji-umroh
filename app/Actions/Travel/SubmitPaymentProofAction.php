<?php

namespace App\Actions\Travel;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\UploadedFile;

class SubmitPaymentProofAction
{
    public function execute(
        Booking $booking,
        int $amount,
        PaymentType $type,
        string $bankName,
        string $senderName,
        ?UploadedFile $proofFile = null,
        ?string $notes = null,
    ): Payment {
        $proofPath = null;

        if ($proofFile !== null) {
            $stored = $proofFile->store('payment-proofs', 'public');
            $proofPath = is_string($stored) ? $stored : null;
        }

        return Payment::query()->create([
            'booking_id' => $booking->id,
            'amount' => $amount,
            'payment_type' => $type,
            'bank_name' => $bankName,
            'sender_name' => $senderName,
            'proof_path' => $proofPath,
            'status' => PaymentStatus::Pending,
            'notes' => $notes,
        ]);
    }
}
