<?php

namespace App\Livewire\Admin;

use App\Enums\DepartureStatus;
use App\Enums\PackageCategory;
use App\Models\Departure;
use App\Models\Package;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Manajemen Paket & Kloter')]
class PackageManager extends Component
{
    public bool $showPackageModal = false;

    public bool $showDepartureModal = false;

    public ?int $editingPackageId = null;

    public string $title = '';

    public string $subtitle = '';

    public string $category = 'umroh_reguler';

    public int $durationDays = 9;

    public string $airline = 'Saudia Airlines';

    public string $hotelMakkah = '';

    public int $hotelMakkahStars = 4;

    public string $hotelMadinah = '';

    public int $hotelMadinahStars = 4;

    public int $priceQuad = 28500000;

    public int $priceTriple = 30500000;

    public int $priceDouble = 32500000;

    public int $dpAmount = 5000000;

    public int $agentCommissionAmount = 1500000;

    public string $summary = '';

    public bool $isFeatured = true;

    // Departure modal fields
    public ?int $departurePackageId = null;

    public string $kloterCode = '';

    public string $departureDate = '';

    public string $returnDate = '';

    public string $embarkationCity = 'Jakarta (CGK)';

    public int $quota = 45;

    public function openCreatePackage(): void
    {
        $this->reset(['editingPackageId', 'title', 'subtitle', 'hotelMakkah', 'hotelMadinah', 'summary']);
        $this->category = PackageCategory::UmrohReguler->value;
        $this->durationDays = 9;
        $this->airline = 'Saudia Airlines';
        $this->hotelMakkahStars = 4;
        $this->hotelMadinahStars = 4;
        $this->priceQuad = 28500000;
        $this->priceTriple = 30500000;
        $this->priceDouble = 32500000;
        $this->dpAmount = 5000000;
        $this->agentCommissionAmount = 1500000;
        $this->isFeatured = true;
        $this->showPackageModal = true;
    }

    public function openEditPackage(int $packageId): void
    {
        $package = Package::query()->findOrFail($packageId);
        $this->editingPackageId = $package->id;
        $this->title = $package->title;
        $this->subtitle = (string) ($package->subtitle ?? '');
        $this->category = $package->category->value;
        $this->durationDays = $package->duration_days;
        $this->airline = $package->airline;
        $this->hotelMakkah = $package->hotel_makkah;
        $this->hotelMakkahStars = $package->hotel_makkah_stars;
        $this->hotelMadinah = $package->hotel_madinah;
        $this->hotelMadinahStars = $package->hotel_madinah_stars;
        $this->priceQuad = $package->price_quad;
        $this->priceTriple = $package->price_triple;
        $this->priceDouble = $package->price_double;
        $this->dpAmount = $package->dp_amount;
        $this->agentCommissionAmount = $package->agent_commission_amount;
        $this->summary = $package->summary;
        $this->isFeatured = $package->is_featured;
        $this->showPackageModal = true;
    }

    public function savePackage(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'category' => ['required', 'in:umroh_reguler,umroh_plus,haji_khusus,haji_furoda'],
            'durationDays' => ['required', 'integer', 'min:3', 'max:45'],
            'airline' => ['required', 'string', 'max:100'],
            'hotelMakkah' => ['required', 'string', 'max:120'],
            'hotelMakkahStars' => ['required', 'integer', 'min:3', 'max:5'],
            'hotelMadinah' => ['required', 'string', 'max:120'],
            'hotelMadinahStars' => ['required', 'integer', 'min:3', 'max:5'],
            'priceQuad' => ['required', 'integer', 'min:1000000'],
            'priceTriple' => ['required', 'integer', 'min:1000000'],
            'priceDouble' => ['required', 'integer', 'min:1000000'],
            'dpAmount' => ['required', 'integer', 'min:500000'],
            'agentCommissionAmount' => ['required', 'integer', 'min:0'],
            'summary' => ['required', 'string', 'min:10'],
        ]);

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle ?: null,
            'category' => $this->category,
            'duration_days' => $this->durationDays,
            'airline' => $this->airline,
            'hotel_makkah' => $this->hotelMakkah,
            'hotel_makkah_stars' => $this->hotelMakkahStars,
            'hotel_madinah' => $this->hotelMadinah,
            'hotel_madinah_stars' => $this->hotelMadinahStars,
            'price_quad' => $this->priceQuad,
            'price_triple' => $this->priceTriple,
            'price_double' => $this->priceDouble,
            'dp_amount' => $this->dpAmount,
            'agent_commission_amount' => $this->agentCommissionAmount,
            'summary' => $this->summary,
            'is_featured' => $this->isFeatured,
        ];

        if ($this->editingPackageId !== null) {
            Package::query()->findOrFail($this->editingPackageId)->update($data);
            Flux::toast(variant: 'success', text: 'Paket berhasil diperbarui.');
        } else {
            $baseSlug = Str::slug($this->title);
            $slug = $baseSlug;
            $counter = 1;
            while (Package::query()->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$counter++;
            }

            Package::query()->create(array_merge($data, [
                'slug' => $slug,
                'image_path' => '/images/demo/hero-kabah.jpg',
                'inclusions' => ['Tiket Pesawat PP', 'Hotel Makkah & Madinah', 'Visa & Asuransi', 'Muthawwif Pembimbing'],
                'exclusions' => ['Paspor & Vaksin', 'Keperluan Pribadi'],
                'is_active' => true,
            ]));
            Flux::toast(variant: 'success', text: 'Paket baru berhasil ditambahkan.');
        }

        $this->showPackageModal = false;
    }

    public function togglePackageActive(int $packageId): void
    {
        $package = Package::query()->findOrFail($packageId);
        $package->update(['is_active' => ! $package->is_active]);
        Flux::toast(variant: 'success', text: 'Status aktif paket diperbarui.');
    }

    public function openCreateDeparture(int $packageId): void
    {
        $package = Package::query()->findOrFail($packageId);
        $this->departurePackageId = $package->id;
        $this->kloterCode = 'KLT-'.Str::upper(Str::random(4));
        $this->departureDate = now()->addDays(45)->toDateString();
        $this->returnDate = now()->addDays(45 + $package->duration_days)->toDateString();
        $this->embarkationCity = 'Jakarta (CGK)';
        $this->quota = 45;
        $this->showDepartureModal = true;
    }

    public function saveDeparture(): void
    {
        $this->validate([
            'departurePackageId' => ['required', 'exists:packages,id'],
            'kloterCode' => ['required', 'string', 'max:30', 'unique:departures,kloter_code'],
            'departureDate' => ['required', 'date'],
            'returnDate' => ['required', 'date', 'after:departureDate'],
            'embarkationCity' => ['required', 'string', 'max:80'],
            'quota' => ['required', 'integer', 'min:5', 'max:200'],
        ]);

        Departure::query()->create([
            'package_id' => (int) $this->departurePackageId,
            'kloter_code' => strtoupper(trim($this->kloterCode)),
            'departure_date' => $this->departureDate,
            'return_date' => $this->returnDate,
            'embarkation_city' => $this->embarkationCity,
            'quota' => $this->quota,
            'seats_taken' => 0,
            'status' => DepartureStatus::Open,
            'manasik_date' => now()->parse($this->departureDate)->subDays(14)->toDateString(),
            'manasik_location' => 'Kantor Pusat '.config('travel.brand_name'),
        ]);

        $this->showDepartureModal = false;
        Flux::toast(variant: 'success', text: 'Kloter keberangkatan baru berhasil ditambahkan.');
    }

    public function render(): View
    {
        return view('livewire.admin.package-manager', [
            'packages' => Package::query()->with('departures')->latest()->get(),
            'categories' => PackageCategory::cases(),
        ]);
    }
}
