<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\RoomType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $booking_code
 * @property int $user_id
 * @property int $departure_id
 * @property int|null $agent_profile_id
 * @property RoomType $room_type
 * @property int $pax_count
 * @property int $unit_price
 * @property int $total_amount
 * @property int $dp_required
 * @property int $paid_amount
 * @property BookingStatus $status
 * @property string $contact_phone
 * @property string|null $notes
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read User $user
 * @property-read Departure $departure
 * @property-read AgentProfile|null $agentProfile
 * @property-read Commission|null $commission
 */
#[Fillable([
    'booking_code',
    'user_id',
    'departure_id',
    'agent_profile_id',
    'room_type',
    'pax_count',
    'unit_price',
    'total_amount',
    'dp_required',
    'paid_amount',
    'status',
    'contact_phone',
    'notes',
])]
class Booking extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'room_type' => RoomType::class,
            'status' => BookingStatus::class,
            'pax_count' => 'integer',
            'unit_price' => 'integer',
            'total_amount' => 'integer',
            'dp_required' => 'integer',
            'paid_amount' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Departure, $this>
     */
    public function departure(): BelongsTo
    {
        return $this->belongsTo(Departure::class);
    }

    /**
     * @return BelongsTo<AgentProfile, $this>
     */
    public function agentProfile(): BelongsTo
    {
        return $this->belongsTo(AgentProfile::class);
    }

    /**
     * @return HasMany<Pilgrim, $this>
     */
    public function pilgrims(): HasMany
    {
        return $this->hasMany(Pilgrim::class);
    }

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    /**
     * @return HasOne<Commission, $this>
     */
    public function commission(): HasOne
    {
        return $this->hasOne(Commission::class);
    }

    public function remainingAmount(): int
    {
        return max(0, $this->total_amount - $this->paid_amount);
    }

    public function paymentProgressPercent(): int
    {
        if ($this->total_amount <= 0) {
            return 100;
        }

        return (int) min(100, round(($this->paid_amount / $this->total_amount) * 100));
    }
}
