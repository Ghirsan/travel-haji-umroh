@use('App\Support\Money')

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <flux:breadcrumbs class="mb-6">
        <flux:breadcrumbs.item href="{{ route('home') }}">Beranda</flux:breadcrumbs.item>
        <flux:breadcrumbs.item href="{{ route('packages.index') }}">Paket Umroh &amp; Haji</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $package->title }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left Column: Image, Details, Itinerary, Inclusions --}}
        <div class="space-y-8 lg:col-span-8">
            <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xs">
                <div class="relative aspect-[16/9]">
                    <img src="{{ $package->imageUrl() }}" alt="{{ $package->title }}" class="h-full w-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                        <flux:badge variant="solid" :color="$package->category->badgeColor()" size="sm" class="shadow-sm ring-1 ring-black/15">
                            {{ $package->category->label() }}
                        </flux:badge>
                        <h1 class="mt-2 font-display text-2xl font-bold sm:text-3xl">{{ $package->title }}</h1>
                        <p class="mt-1 text-sm text-zinc-200">{{ $package->subtitle }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 border-t border-zinc-100 p-5 sm:grid-cols-4">
                    <div>
                        <span class="text-xs text-zinc-400">Durasi Perjalanan</span>
                        <p class="mt-0.5 text-sm font-semibold text-zinc-900">{{ $package->duration_days }} Hari</p>
                    </div>
                    <div>
                        <span class="text-xs text-zinc-400">Maskapai</span>
                        <p class="mt-0.5 text-sm font-semibold text-zinc-900">{{ $package->airline }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-zinc-400">Hotel Makkah</span>
                        <p class="mt-0.5 text-sm font-semibold text-zinc-900">{{ $package->hotel_makkah_stars }}&#9733; {{ $package->hotel_makkah }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-zinc-400">Hotel Madinah</span>
                        <p class="mt-0.5 text-sm font-semibold text-zinc-900">{{ $package->hotel_madinah_stars }}&#9733; {{ $package->hotel_madinah }}</p>
                    </div>
                </div>
            </div>

            {{-- Summary --}}
            <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                <h2 class="font-display text-xl font-bold text-emerald-950">Ringkasan Program</h2>
                <p class="mt-3 text-sm leading-relaxed text-zinc-600">{{ $package->summary }}</p>
            </div>

            {{-- Departures / Kloter Schedule --}}
            <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                <h2 class="font-display text-xl font-bold text-emerald-950">Jadwal Keberangkatan (Kloter)</h2>
                <p class="mt-1 text-xs text-zinc-500">Pilih tanggal keberangkatan untuk langsung melanjutkan ke formulir pendaftaran.</p>

                <div class="mt-5 space-y-3">
                    @forelse ($package->departures as $dep)
                        <div class="flex flex-col justify-between gap-4 rounded-xl border border-zinc-200 p-4 sm:flex-row sm:items-center">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-emerald-900">{{ $dep->kloter_code }}</span>
                                    <flux:badge :color="$dep->status->badgeColor()" size="sm">{{ $dep->status->label() }}</flux:badge>
                                    <span class="text-xs text-zinc-500">{{ $dep->embarkation_city }}</span>
                                </div>
                                <p class="mt-1 text-sm font-semibold text-zinc-900">
                                    {{ $dep->departure_date->translatedFormat('d M Y') }} &ndash; {{ $dep->return_date->translatedFormat('d M Y') }}
                                </p>
                                @if ($dep->manasik_date)
                                    <p class="mt-0.5 text-xs text-zinc-500">
                                        Manasik: {{ $dep->manasik_date->translatedFormat('d M Y') }} ({{ $dep->manasik_location }})
                                    </p>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-4 sm:justify-end">
                                <div class="text-right">
                                    <span class="block text-xs text-zinc-400">Sisa Kursi</span>
                                    <span class="text-sm font-bold {{ $dep->remainingSeats() <= 5 ? 'text-amber-700' : 'text-emerald-800' }}">
                                        {{ $dep->remainingSeats() }} / {{ $dep->quota }}
                                    </span>
                                </div>

                                @if ($dep->isBookable())
                                    <flux:button
                                        size="sm"
                                        variant="primary"
                                        href="{{ route('booking.create', ['departure' => $dep, 'room' => $selectedRoom]) }}"
                                    >
                                        Daftar Kloter
                                    </flux:button>
                                @else
                                    <flux:button size="sm" disabled>Penuh</flux:button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500">Jadwal kloter berikutnya segera dibuka. Hubungi admin via WhatsApp.</p>
                    @endforelse
                </div>
            </div>

            {{-- Alpine Accordion Itinerary --}}
            <div class="rounded-2xl border border-zinc-200 bg-white p-6" x-data="{ openDay: 1 }">
                <h2 class="font-display text-xl font-bold text-emerald-950">Rencana Perjalanan (Itinerary)</h2>
                <div class="mt-4 divide-y divide-zinc-100">
                    @foreach ($package->itineraries as $item)
                        <div class="py-3">
                            <button
                                type="button"
                                @click="openDay = openDay === {{ $item->day_number }} ? null : {{ $item->day_number }}"
                                class="flex w-full items-center justify-between text-left"
                            >
                                <div class="flex items-center gap-3">
                                    <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800">
                                        Hari {{ $item->day_number }}
                                    </span>
                                    <span class="text-sm font-semibold text-zinc-900">{{ $item->title }}</span>
                                </div>
                                <span class="text-xs text-zinc-400" x-text="openDay === {{ $item->day_number }} ? 'Tutup' : 'Lihat'"></span>
                            </button>
                            <div x-show="openDay === {{ $item->day_number }}" x-collapse class="mt-2 ps-16 text-sm leading-relaxed text-zinc-600">
                                {{ $item->description }}
                                @if ($item->location)
                                    <p class="mt-1 text-xs font-medium text-amber-700">Lokasi: {{ $item->location }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Inclusions / Exclusions --}}
            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-emerald-200 bg-white p-6">
                    <h3 class="font-display text-lg font-bold text-emerald-900">Harga Sudah Termasuk</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-zinc-700">
                        @foreach ($package->inclusions as $inc)
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-emerald-600">&#10003;</span>
                                <span>{{ $inc }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="rounded-2xl border border-zinc-200 bg-white p-6">
                    <h3 class="font-display text-lg font-bold text-zinc-900">Belum Termasuk</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-zinc-600">
                        @foreach ($package->exclusions as $exc)
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-zinc-400">&bull;</span>
                                <span>{{ $exc }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- Right Column: Sticky Room Type Price Calculator --}}
        <div class="lg:col-span-4">
            <div class="sticky top-24 rounded-2xl border border-emerald-900/15 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Pilih Tipe Kamar</p>
                <div class="mt-3 space-y-2.5">
                    @foreach ($roomTypes as $room)
                        <button
                            type="button"
                            wire:click="selectRoom('{{ $room->value }}')"
                            class="flex w-full items-center justify-between rounded-xl border p-3.5 text-left transition {{ $selectedRoom === $room->value ? 'border-emerald-800 bg-emerald-50/70 ring-1 ring-emerald-800' : 'border-zinc-200 hover:bg-zinc-50' }}"
                        >
                            <div>
                                <p class="text-sm font-semibold text-zinc-900">{{ $room->shortLabel() }}</p>
                                <p class="text-xs text-zinc-500">{{ $room->label() }}</p>
                            </div>
                            <span class="text-sm font-bold text-emerald-900">
                                {{ Money::rupiah($package->priceForRoom($room)) }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="mt-6 space-y-2 border-t border-zinc-100 pt-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Harga per Jamaah</span>
                        <span class="font-bold text-emerald-950">{{ Money::rupiah($activePrice) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Uang Muka (DP) / Jamaah</span>
                        <span class="font-semibold text-amber-700">{{ Money::rupiah($package->dp_amount) }}</span>
                    </div>
                </div>

                @php
                    $firstBookable = $package->departures->first(fn ($d) => $d->isBookable());
                @endphp
                <div class="mt-6 space-y-2.5">
                    @if ($firstBookable)
                        <flux:button
                            variant="primary"
                            class="w-full"
                            href="{{ route('booking.create', ['departure' => $firstBookable, 'room' => $selectedRoom]) }}"
                        >
                            Daftar Sekarang ({{ $firstBookable->kloter_code }})
                        </flux:button>
                    @endif
                    <flux:button
                        variant="outline"
                        class="w-full"
                        href="https://wa.me/{{ config('travel.whatsapp') }}?text={{ urlencode('Assalamu\'alaikum, saya tertarik dengan paket ' . $package->title) }}"
                        target="_blank"
                    >
                        Tanya Admin via WhatsApp
                    </flux:button>
                </div>
            </div>
        </div>
    </div>
</div>

