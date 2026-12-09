<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $booking_id
 * @property int $amount
 * @property PaymentType $payment_type
 * @property string $bank_name
 * @property string $sender_name
 * @property string|null $proof_path
 * @property PaymentStatus $status
 * @property string|null $notes
 * @property int|null $verified_by
 * @property CarbonImmutable|null $verified_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Booking $booking
 * @property-read User|null $verifier
 */
#[Fillable([
    'booking_id',
    'amount',
    'payment_type',
    'bank_name',
    'sender_name',
    'proof_path',
    'status',
    'notes',
    'verified_by',
    'verified_at',
])]
class Payment extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'payment_type' => PaymentType::class,
            'status' => PaymentStatus::class,
            'verified_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<Booking, $this>
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function proofUrl(): ?string
    {
        if (! $this->proof_path) {
            return null;
        }

        if (str_starts_with($this->proof_path, '/') || str_starts_with($this->proof_path, 'http')) {
            return $this->proof_path;
        }

        return asset('storage/'.$this->proof_path);
    }
}
