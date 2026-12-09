<?php

namespace App\Livewire\Public;

use App\Enums\PackageCategory;
use App\Models\GalleryItem;
use App\Models\Package;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::public')]
#[Title('Beranda — Perjalanan Ibadah Umroh & Haji Amanah')]
class HomePage extends Component
{
    public string $search = '';

    public string $category = '';

    public function searchPackages(): void
    {
        $this->redirect(route('packages.index', array_filter([
            'search' => $this->search,
            'category' => $this->category,
        ])));
    }

    public function render(): View
    {
        $featuredPackages = Package::query()
            ->active()
            ->featured()
            ->with(['departures' => fn ($q) => $q->upcoming()])
            ->take(6)
            ->get();

        $testimonials = Testimonial::query()->published()->latest()->take(4)->get();
        $galleryItems = GalleryItem::query()->orderBy('sort_order')->take(4)->get();

        return view('livewire.public.home-page', [
            'featuredPackages' => $featuredPackages,
            'testimonials' => $testimonials,
            'galleryItems' => $galleryItems,
            'categories' => PackageCategory::cases(),
        ]);
    }
}
