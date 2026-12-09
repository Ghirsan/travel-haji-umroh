@use('App\Support\Money')

<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="flex flex-col justify-between gap-4 border-b border-zinc-200 pb-6 md:flex-row md:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Jadwal Resmi 2026 / 2027</p>
            <h1 class="mt-1 font-display text-3xl font-bold text-emerald-950">Katalog Paket Umroh &amp; Haji</h1>
            <p class="mt-2 text-sm text-zinc-600">
                Temukan paket ibadah sesuai jadwal keberangkatan dan anggaran keluarga Anda.
            </p>
        </div>
        <div class="text-xs text-zinc-500">
            Menampilkan <strong>{{ $packages->count() }}</strong> paket tersedia
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="mt-6 grid gap-3 rounded-2xl border border-zinc-200 bg-white p-4 shadow-xs md:grid-cols-12">
        <div class="md:col-span-5">
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Cari paket, maskapai, atau nama hotel..."
                icon="magnifying-glass"
            />
        </div>
        <div class="md:col-span-3">
            <flux:select wire:model.live="category">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                @endforeach
            </flux:select>
        </div>
        <div class="md:col-span-3">
            <flux:select wire:model.live="sort">
                <option value="terdekat">Urutkan: Unggulan</option>
                <option value="termurah">Harga Terendah</option>
                <option value="termahal">Harga Tertinggi</option>
            </flux:select>
        </div>
        <div class="flex items-center md:col-span-1">
            <flux:button variant="ghost" size="sm" wire:click="resetFilters" class="w-full">
                Reset
            </flux:button>
        </div>
    </div>

    {{-- Package Grid --}}
    @if ($packages->isEmpty())
        <div class="mt-12 rounded-2xl border border-dashed border-zinc-300 bg-white p-12 text-center">
            <flux:heading size="lg">Paket Tidak Ditemukan</flux:heading>
            <flux:text class="mt-2">Belum ada paket yang sesuai dengan kata kunci atau kategori yang Anda pilih.</flux:text>
            <div class="mt-4">
                <flux:button wire:click="resetFilters" variant="primary">Tampilkan Semua Paket</flux:button>
            </div>
        </div>
    @else
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $package)
                @php
                    $bookableDepartures = $package->departures->filter(fn ($dep) => $dep->isBookable());
                    $nextDeparture = $bookableDepartures->first() ?? $package->departures->first();
                @endphp
                <article wire:key="pkg-{{ $package->id }}" class="flex flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xs transition hover:shadow-md">
                    <div class="relative aspect-[16/10] overflow-hidden bg-zinc-100">
                        <img src="{{ $package->imageUrl() }}" alt="{{ $package->title }}" class="h-full w-full object-cover" />
                        <div class="absolute inset-x-0 top-0 flex items-center justify-between bg-gradient-to-b from-black/40 to-transparent p-3">
                            <flux:badge variant="solid" :color="$package->category->badgeColor()" size="sm" class="shadow-sm ring-1 ring-black/15">
                                {{ $package->category->label() }}
                            </flux:badge>
                            <span class="rounded-full bg-black/75 px-2.5 py-1 text-xs font-medium text-white shadow-sm">
                                {{ $package->duration_days }} Hari
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="font-display text-lg font-bold text-zinc-900">
                            <a href="{{ route('packages.show', $package) }}" class="hover:text-emerald-800">
                                {{ $package->title }}
                            </a>
                        </h2>
                        <p class="mt-1 text-xs text-zinc-500">{{ $package->subtitle }}</p>

                        <div class="mt-4 space-y-1.5 border-t border-zinc-100 pt-3 text-xs text-zinc-600">
                            <div class="flex justify-between">
                                <span class="text-zinc-400">Maskapai</span>
                                <span class="font-medium text-zinc-800">{{ $package->airline }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-400">Makkah / Madinah</span>
                                <span class="font-medium text-zinc-800">{{ $package->hotel_makkah_stars }}&#9733; / {{ $package->hotel_madinah_stars }}&#9733;</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-400">Kloter Tersedia</span>
                                <span class="font-medium text-emerald-800">
                                    {{ $bookableDepartures->count() }} jadwal
                                    @if ($nextDeparture)
                                        ({{ $nextDeparture->departure_date->translatedFormat('M Y') }})
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="mt-5 flex items-end justify-between border-t border-zinc-100 pt-4">
                            <div>
                                <span class="block text-[11px] text-zinc-400">Harga Quad / Jamaah</span>
                                <span class="text-lg font-bold text-emerald-900">{{ Money::rupiah($package->price_quad) }}</span>
                            </div>
                            <flux:button size="sm" variant="primary" href="{{ route('packages.show', $package) }}">
                                Pilih Kloter
                            </flux:button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>

