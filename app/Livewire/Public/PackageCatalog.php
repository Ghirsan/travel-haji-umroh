<?php

namespace App\Livewire\Public;

use App\Enums\PackageCategory;
use App\Models\Package;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::public')]
#[Title('Katalog Paket Umroh & Haji')]
class PackageCatalog extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $sort = 'terdekat';

    public function resetFilters(): void
    {
        $this->search = '';
        $this->category = '';
        $this->sort = 'terdekat';
    }

    public function render(): View
    {
        $query = Package::query()
            ->active()
            ->with(['departures' => fn ($q) => $q->upcoming()]);

        if (filled($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function (Builder $q) use ($term): void {
                $q->where('title', 'like', $term)
                    ->orWhere('subtitle', 'like', $term)
                    ->orWhere('airline', 'like', $term)
                    ->orWhere('hotel_makkah', 'like', $term);
            });
        }

        if (filled($this->category)) {
            $query->where('category', $this->category);
        }

        match ($this->sort) {
            'termurah' => $query->orderBy('price_quad'),
            'termahal' => $query->orderByDesc('price_quad'),
            default => $query->orderByDesc('is_featured')->orderBy('price_quad'),
        };

        return view('livewire.public.package-catalog', [
            'packages' => $query->get(),
            'categories' => PackageCategory::cases(),
        ]);
    }
}
