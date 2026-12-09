<?php

namespace App\Models;

use App\Enums\DepartureStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $package_id
 * @property string $kloter_code
 * @property CarbonImmutable $departure_date
 * @property CarbonImmutable $return_date
 * @property string $embarkation_city
 * @property int $quota
 * @property int $seats_taken
 * @property DepartureStatus $status
 * @property CarbonImmutable|null $manasik_date
 * @property string|null $manasik_location
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Package $package
 */
#[Fillable([
    'package_id',
    'kloter_code',
    'departure_date',
    'return_date',
    'embarkation_city',
    'quota',
    'seats_taken',
    'status',
    'manasik_date',
    'manasik_location',
])]
class Departure extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'departure_date' => 'immutable_date',
            'return_date' => 'immutable_date',
            'manasik_date' => 'immutable_date',
            'quota' => 'integer',
            'seats_taken' => 'integer',
            'status' => DepartureStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Package, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * @return HasMany<Booking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * @param  Builder<Departure>  $query
     * @return Builder<Departure>
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('departure_date', '>=', now()->toDateString())
            ->orderBy('departure_date');
    }

    public function remainingSeats(): int
    {
        return max(0, $this->quota - $this->seats_taken);
    }

    public function occupancyPercent(): int
    {
        if ($this->quota <= 0) {
            return 100;
        }

        return (int) min(100, round(($this->seats_taken / $this->quota) * 100));
    }

    public function isBookable(): bool
    {
        return $this->remainingSeats() > 0
            && in_array($this->status, [DepartureStatus::Open, DepartureStatus::AlmostFull], true);
    }
}
