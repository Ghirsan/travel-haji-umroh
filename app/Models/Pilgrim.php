<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $booking_id
 * @property string $full_name
 * @property string $nik
 * @property string|null $passport_number
 * @property string $gender
 * @property CarbonImmutable|null $birth_date
 * @property string|null $phone
 * @property array<string, bool> $document_checklist
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Booking $booking
 */
#[Fillable([
    'booking_id',
    'full_name',
    'nik',
    'passport_number',
    'gender',
    'birth_date',
    'phone',
    'document_checklist',
])]
class Pilgrim extends Model
{
    /**
     * @return array<string, string>
     */
    public static function documentLabels(): array
    {
        return [
            'ktp' => 'KTP Asli',
            'kk' => 'Kartu Keluarga (KK)',
            'paspor' => 'Paspor Aktif (Min. 8 Bulan)',
            'vaksin' => 'Sertifikat Vaksin Meningitis',
            'foto' => 'Pas Foto 4x6 Latar Putih',
        ];
    }

    /**
     * @return array<string, bool>
     */
    public static function defaultDocumentChecklist(): array
    {
        return [
            'ktp' => false,
            'kk' => false,
            'paspor' => false,
            'vaksin' => false,
            'foto' => false,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'immutable_date',
            'document_checklist' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Booking, $this>
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function completedDocumentsCount(): int
    {
        return collect($this->document_checklist)->filter(fn (bool $done): bool => $done)->count();
    }

    public function totalDocumentsCount(): int
    {
        return count(self::documentLabels());
    }
}
