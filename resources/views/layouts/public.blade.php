<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        @include('partials.head', ['title' => $title ?? null])
    </head>
    <body class="min-h-screen bg-alabaster font-sans text-zinc-800 antialiased">
        @if (session('referral_code'))
            <div class="bg-emerald-950 px-4 py-2 text-center text-xs text-emerald-100">
                <span>Anda mengakses melalui link Mitra resmi:</span>
                <span class="ms-1 rounded bg-amber-400/20 px-2 py-0.5 font-semibold text-amber-300">{{ session('referral_code') }}</span>
                <span class="ms-1 hidden sm:inline">— Kode referral akan otomatis tercatat saat pendaftaran.</span>
            </div>
        @endif

        <header class="sticky top-0 z-40 border-b border-emerald-950/10 bg-white/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-xl bg-emerald-900 text-amber-300 shadow-sm">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 10.5L12 4l8 6.5V20a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9.5z" />
                            <path d="M9 21v-6a3 3 0 0 1 6 0v6" />
                        </svg>
                    </div>
                    <div>
                        <span class="block font-display text-lg font-bold tracking-tight text-emerald-950">
                            {{ config('travel.brand_name') }}
                        </span>
                        <span class="block text-[11px] font-medium tracking-wide text-amber-700">
                            PPIU {{ config('travel.ppiu_number') }}
                        </span>
                    </div>
                </a>

                <nav class="hidden items-center gap-7 text-sm font-medium text-zinc-700 md:flex">
                    <a href="{{ route('home') }}" class="transition hover:text-emerald-800 {{ request()->routeIs('home') ? 'font-semibold text-emerald-900' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('packages.index') }}" class="transition hover:text-emerald-800 {{ request()->routeIs('packages.*') ? 'font-semibold text-emerald-900' : '' }}">
                        Paket Umroh &amp; Haji
                    </a>
                    <a href="{{ route('booking.track') }}" class="transition hover:text-emerald-800 {{ request()->routeIs('booking.track') ? 'font-semibold text-emerald-900' : '' }}">
                        Cek Booking
                    </a>
                    <a href="{{ request()->routeIs('home') ? '#galeri' : route('home').'#galeri' }}" class="transition hover:text-emerald-800">
                        Galeri
                    </a>
                    <a href="{{ request()->routeIs('home') ? '#testimoni' : route('home').'#testimoni' }}" class="transition hover:text-emerald-800">
                        Testimoni
                    </a>
                </nav>

                <div class="flex items-center gap-2.5">
                    @auth
                        <flux:button variant="primary" size="sm" href="{{ auth()->user()->portalRoute() }}">
                            Portal {{ auth()->user()->role->label() }}
                        </flux:button>
                    @else
                        <flux:button variant="ghost" size="sm" href="{{ route('login') }}" class="hidden sm:inline-flex">
                            Masuk
                        </flux:button>
                        <flux:button variant="primary" size="sm" href="{{ route('packages.index') }}">
                            Pilih Paket
                        </flux:button>
                    @endauth
                </div>
            </div>
        </header>

        <main>
            {{ $slot }}
        </main>

        <footer class="mt-20 border-t border-emerald-950/10 bg-emerald-950 text-emerald-100">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="grid gap-10 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <div class="flex items-center gap-3">
                            <div class="flex size-10 items-center justify-center rounded-xl bg-emerald-800 text-amber-300">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M4 10.5L12 4l8 6.5V20a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9.5z" />
                                    <path d="M9 21v-6a3 3 0 0 1 6 0v6" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-display text-xl font-bold text-white">{{ config('travel.brand_name') }}</p>
                                <p class="text-xs text-amber-300">{{ config('travel.tagline') }}</p>
                            </div>
                        </div>
                        <p class="mt-4 max-w-md text-sm leading-relaxed text-emerald-200/80">
                            Penyelenggara Perjalanan Ibadah Umroh (PPIU {{ config('travel.ppiu_number') }}) dan Penyelenggara Ibadah Haji Khusus (PIHK {{ config('travel.pihk_number') }}) berizin resmi Kementerian Agama RI.
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">Navigasi</p>
                        <ul class="mt-3 space-y-2 text-sm text-emerald-100/85">
                            <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                            <li><a href="{{ route('packages.index') }}" class="hover:text-white">Katalog Paket</a></li>
                            <li><a href="{{ route('booking.track') }}" class="hover:text-white">Cek Status Booking</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white">Login Portal</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">Kantor &amp; Konsultasi</p>
                        <ul class="mt-3 space-y-2 text-sm text-emerald-100/85">
                            <li>{{ config('travel.address') }}</li>
                            <li>WhatsApp: {{ config('travel.phone_display') }}</li>
                            <li>Email: {{ config('travel.email') }}</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-emerald-800/60 pt-6 text-xs text-emerald-300/75 sm:flex-row">
                    <p>&copy; {{ now()->year }} {{ config('travel.brand_name') }}. Seluruh hak cipta dilindungi.</p>
                    <p>Preview Aplikasi Web Travel Haji &amp; Umrah — Laravel 13 &amp; Livewire</p>
                </div>
            </div>
        </footer>

        <a
            href="https://wa.me/{{ config('travel.whatsapp') }}?text={{ urlencode('Assalamu\'alaikum, saya ingin konsultasi paket Umroh/Haji dari ' . config('travel.brand_name') . '.') }}"
            target="_blank"
            rel="noopener"
            class="fixed right-5 bottom-5 z-40 flex items-center gap-2 rounded-full bg-emerald-700 px-4 py-3 text-xs font-semibold text-white shadow-xl transition hover:bg-emerald-600"
        >
            <flux:icon.chat-bubble-left-right class="size-4" />
            <span>Konsultasi WhatsApp</span>
        </a>

        <livewire:demo.role-switcher />

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>

