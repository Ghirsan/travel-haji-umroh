<?php

namespace App\Models;

use App\Enums\PackageCategory;
use App\Enums\RoomType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string|null $subtitle
 * @property PackageCategory $category
 * @property int $duration_days
 * @property string $airline
 * @property string $hotel_makkah
 * @property int $hotel_makkah_stars
 * @property string $hotel_madinah
 * @property int $hotel_madinah_stars
 * @property int $price_quad
 * @property int $price_triple
 * @property int $price_double
 * @property int $dp_amount
 * @property int $agent_commission_amount
 * @property string|null $image_path
 * @property string $summary
 * @property array<int, string> $inclusions
 * @property array<int, string> $exclusions
 * @property bool $is_featured
 * @property bool $is_active
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable([
    'slug',
    'title',
    'subtitle',
    'category',
    'duration_days',
    'airline',
    'hotel_makkah',
    'hotel_makkah_stars',
    'hotel_madinah',
    'hotel_madinah_stars',
    'price_quad',
    'price_triple',
    'price_double',
    'dp_amount',
    'agent_commission_amount',
    'image_path',
    'summary',
    'inclusions',
    'exclusions',
    'is_featured',
    'is_active',
])]
class Package extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => PackageCategory::class,
            'duration_days' => 'integer',
            'hotel_makkah_stars' => 'integer',
            'hotel_madinah_stars' => 'integer',
            'price_quad' => 'integer',
            'price_triple' => 'integer',
            'price_double' => 'integer',
            'dp_amount' => 'integer',
            'agent_commission_amount' => 'integer',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Departure, $this>
     */
    public function departures(): HasMany
    {
        return $this->hasMany(Departure::class)->orderBy('departure_date');
    }

    /**
     * @return HasMany<Itinerary, $this>
     */
    public function itineraries(): HasMany
    {
        return $this->hasMany(Itinerary::class)->orderBy('day_number');
    }

    /**
     * @param  Builder<Package>  $query
     * @return Builder<Package>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Package>  $query
     * @return Builder<Package>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function priceForRoom(RoomType $roomType): int
    {
        return match ($roomType) {
            RoomType::Quad => $this->price_quad,
            RoomType::Triple => $this->price_triple,
            RoomType::Double => $this->price_double,
        };
    }

    public function imageUrl(): string
    {
        $path = $this->image_path ?: 'images/demo/hero-kabah.jpg';

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }
}
