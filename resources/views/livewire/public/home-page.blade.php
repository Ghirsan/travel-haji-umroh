@use('App\Support\Money')

<div>
    {{-- Editorial Hero --}}
    <section class="relative overflow-hidden bg-emerald-950 text-white">
        <img
            src="{{ asset('images/demo/hero-kabah.jpg') }}"
            alt="Masjidil Haram dan Ka'bah"
            class="absolute inset-0 h-full w-full object-cover opacity-45"
        />
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-950/95 via-emerald-950/75 to-emerald-900/40"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-amber-400/15 px-3.5 py-1 text-xs font-semibold text-amber-200 backdrop-blur-xs">
                    <span class="size-2 rounded-full bg-amber-400"></span>
                    <span>Berizin Resmi Kemenag RI • PPIU {{ config('travel.ppiu_number') }}</span>
                </div>

                <h1 class="mt-5 font-display text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Wujudkan Ibadah <span class="text-amber-300">Tanah Suci</span> Penuh Ketenangan
                </h1>

                <p class="mt-5 text-base leading-relaxed text-emerald-100/90 sm:text-lg">
                    Pendampingan manasik sesuai sunnah, akomodasi hotel dekat pelataran Masjidil Haram &amp; Nabawi, serta transparansi jadwal keberangkatan dan pembayaran dalam satu portal digital.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <flux:button variant="primary" href="{{ route('packages.index') }}" class="!bg-amber-500 !text-emerald-950 hover:!bg-amber-400">
                        Lihat Semua Paket
                    </flux:button>
                    <flux:button variant="ghost" href="{{ route('booking.track') }}" class="!border !border-white/30 !text-white hover:!bg-white/10">
                        Cek Status Booking
                    </flux:button>
                </div>
            </div>

            {{-- Quick Package Finder --}}
            <form
                wire:submit="searchPackages"
                class="mt-12 grid gap-3 rounded-2xl border border-white/15 bg-white/95 p-4 text-zinc-800 shadow-2xl backdrop-blur-md md:grid-cols-12"
            >
                <div class="md:col-span-5">
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-zinc-500">Cari Paket / Tujuan</label>
                    <input
                        type="text"
                        wire:model="search"
                        placeholder="Misal: Syawal, Turki, Bintang 5, Haji..."
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-sm focus:border-emerald-700 focus:outline-hidden"
                    />
                </div>
                <div class="md:col-span-4">
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-zinc-500">Kategori Program</label>
                    <select
                        wire:model="category"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-sm focus:border-emerald-700 focus:outline-hidden"
                    >
                        <option value="">Semua Program</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end md:col-span-3">
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-emerald-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800"
                    >
                        Cari Jadwal Paket
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Trust Metrics Strip --}}
    <section class="border-b border-emerald-950/10 bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-8 sm:px-6 md:grid-cols-4 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800">
                    <flux:icon.shield-check class="size-6" />
                </div>
                <div>
                    <p class="text-sm font-bold text-zinc-900">Izin PPIU &amp; PIHK</p>
                    <p class="text-xs text-zinc-500">Terdaftar Resmi Kemenag RI</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800">
                    <flux:icon.users class="size-6" />
                </div>
                <div>
                    <p class="text-sm font-bold text-zinc-900">12.400+ Jamaah</p>
                    <p class="text-xs text-zinc-500">Berangkat Sejak 2015</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800">
                    <flux:icon.building-office-2 class="size-6" />
                </div>
                <div>
                    <p class="text-sm font-bold text-zinc-900">Hotel Pelataran</p>
                    <p class="text-xs text-zinc-500">Akses Mudah Ke Masjid</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <flux:icon.star class="size-6" />
                </div>
                <div>
                    <p class="text-sm font-bold text-zinc-900">Rating 4.9 / 5.0</p>
                    <p class="text-xs text-zinc-500">Kepuasan Alumni Jamaah</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Packages --}}
    <section id="paket-unggulan" class="scroll-mt-20 mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Program Pilihan</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-emerald-950">
                    Paket Umroh &amp; Haji Unggulan
                </h2>
                <p class="mt-2 max-w-xl text-sm text-zinc-600">
                    Pilih program keberangkatan terbaik dengan kepastian jadwal kloter, maskapai terpercaya, dan fasilitas transparan.
                </p>
            </div>
            <flux:button variant="outline" href="{{ route('packages.index') }}">
                Lihat Semua Paket &rarr;
            </flux:button>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($featuredPackages as $package)
                @php
                    $nextDeparture = $package->departures->first(fn ($dep) => $dep->isBookable()) ?? $package->departures->first();
                @endphp
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="relative aspect-[16/10] overflow-hidden bg-zinc-100">
                        <img
                            src="{{ $package->imageUrl() }}"
                            alt="{{ $package->title }}"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                        />
                        <div class="absolute inset-x-0 top-0 flex items-center justify-between bg-gradient-to-b from-black/40 to-transparent p-3">
                            <flux:badge variant="solid" :color="$package->category->badgeColor()" size="sm" class="shadow-sm ring-1 ring-black/15">
                                {{ $package->category->label() }}
                            </flux:badge>
                            <span class="rounded-full bg-black/75 px-2.5 py-1 text-xs font-medium text-white shadow-sm backdrop-blur-xs">
                                {{ $package->duration_days }} Hari
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="font-display text-lg font-bold leading-snug text-zinc-900">
                            <a href="{{ route('packages.show', $package) }}" class="hover:text-emerald-800">
                                {{ $package->title }}
                            </a>
                        </h3>
                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-zinc-500">
                            {{ $package->subtitle }}
                        </p>

                        <div class="mt-4 space-y-2 border-t border-zinc-100 pt-4 text-xs text-zinc-600">
                            <div class="flex items-center justify-between">
                                <span class="text-zinc-400">Maskapai</span>
                                <span class="font-medium text-zinc-800">{{ $package->airline }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-zinc-400">Hotel Makkah</span>
                                <span class="font-medium text-zinc-800">{{ $package->hotel_makkah_stars }}&#9733; {{ Str::limit($package->hotel_makkah, 24) }}</span>
                            </div>
                            @if ($nextDeparture)
                                <div class="flex items-center justify-between">
                                    <span class="text-zinc-400">Kloter Terdekat</span>
                                    <span class="font-medium text-emerald-800">
                                        {{ $nextDeparture->departure_date->translatedFormat('d M Y') }} ({{ $nextDeparture->remainingSeats() }} seat)
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="mt-5 flex items-end justify-between border-t border-zinc-100 pt-4">
                            <div>
                                <span class="block text-[11px] text-zinc-400">Mulai dari (Quad)</span>
                                <span class="text-lg font-bold text-emerald-900">
                                    {{ Money::rupiah($package->price_quad) }}
                                </span>
                            </div>
                            <flux:button size="sm" variant="primary" href="{{ route('packages.show', $package) }}">
                                Detail Paket
                            </flux:button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section id="keunggulan" class="scroll-mt-20 border-y border-emerald-950/10 bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Keunggulan Layanan</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-emerald-950">
                    Kenapa Memilih {{ config('travel.brand_name') }}?
                </h2>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-zinc-100 bg-alabaster p-6">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                        <flux:icon.check-badge class="size-6" />
                    </div>
                    <h3 class="mt-4 font-display text-lg font-semibold text-zinc-900">5 Pasti Umroh</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                        Pasti travel berizin, pasti jadwal keberangkatan, pasti maskapai, pasti hotel, dan pasti visa resmi terbit.
                    </p>
                </div>
                <div class="rounded-2xl border border-zinc-100 bg-alabaster p-6">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                        <flux:icon.academic-cap class="size-6" />
                    </div>
                    <h3 class="mt-4 font-display text-lg font-semibold text-zinc-900">Pembimbing Sunnah</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                        Didampingi Asatidz dan Muthawwif berpengalaman mulai dari manasik intensif hingga kepulangan.
                    </p>
                </div>
                <div class="rounded-2xl border border-zinc-100 bg-alabaster p-6">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                        <flux:icon.document-check class="size-6" />
                    </div>
                    <h3 class="mt-4 font-display text-lg font-semibold text-zinc-900">Portal Transparan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                        Pantau status pelunasan, verifikasi DP, kelengkapan paspor &amp; vaksin langsung dari akun jamaah.
                    </p>
                </div>
                <div class="rounded-2xl border border-zinc-100 bg-alabaster p-6">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                        <flux:icon.heart class="size-6" />
                    </div>
                    <h3 class="mt-4 font-display text-lg font-semibold text-zinc-900">Ramah Lansia</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                        Tersedia tim handling khusus, kursi roda siap sedia, dan pilihan hotel tepat di pelataran masjid.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Gallery Section --}}
    <section id="galeri" class="scroll-mt-20 mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Dokumentasi Perjalanan</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-emerald-950">Galeri Tanah Suci &amp; Fasilitas</h2>
            </div>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($galleryItems as $item)
                <figure class="group overflow-hidden rounded-2xl border border-zinc-200/70 bg-white shadow-xs">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img
                            src="{{ $item->imageUrl() }}"
                            alt="{{ $item->title }}"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                        />
                    </div>
                    <figcaption class="p-4">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700">{{ $item->category }}</span>
                        <p class="mt-1 text-sm font-semibold text-zinc-900">{{ $item->title }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $item->caption }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    {{-- Testimonials --}}
    <section id="testimoni" class="scroll-mt-20 border-t border-emerald-950/10 bg-emerald-950 py-16 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold uppercase tracking-widest text-amber-300">Kesan Alumni Jamaah</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-white">Cerita Perjalanan Penuh Berkah</h2>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @foreach ($testimonials as $item)
                    <div class="rounded-2xl border border-emerald-800/70 bg-emerald-900/50 p-6">
                        <div class="flex items-center gap-1 text-amber-400">
                            @for ($i = 0; $i < $item->rating; $i++)
                                <span>&#9733;</span>
                            @endfor
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-emerald-50/90">
                            "{{ $item->quote }}"
                        </p>
                        <div class="mt-4 flex items-center justify-between border-t border-emerald-800/60 pt-4 text-xs">
                            <div>
                                <p class="font-semibold text-white">{{ $item->jamaah_name }}</p>
                                <p class="text-emerald-300/80">{{ $item->city }}</p>
                            </div>
                            <span class="rounded-full bg-emerald-950/70 px-3 py-1 text-amber-300">
                                {{ $item->package_name }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

