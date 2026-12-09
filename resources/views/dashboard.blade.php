<x-layouts::app title="Pusat Portal">
    <div class="space-y-6">
        <div class="rounded-2xl border border-emerald-900/15 bg-gradient-to-r from-emerald-950 via-emerald-900 to-emerald-800 p-6 text-white shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-amber-300">
                        {{ config('travel.brand_name') }}
                    </p>
                    <h1 class="mt-1 font-display text-2xl font-semibold">
                        Assalamu'alaikum, {{ auth()->user()->name }}
                    </h1>
                    <p class="mt-1 text-sm text-emerald-100/85">
                        Anda masuk sebagai <strong>{{ auth()->user()->role->label() }}</strong>. Pilih portal di bawah untuk melanjutkan.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <flux:button variant="filled" href="{{ auth()->user()->portalRoute() }}" wire:navigate>
                        Buka Portal {{ auth()->user()->role->label() }}
                    </flux:button>
                    <flux:button variant="ghost" href="{{ route('home') }}" class="!text-white hover:!bg-white/10">
                        Website Publik
                    </flux:button>
                </div>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="lg">Katalog Paket</flux:heading>
                <flux:text class="mt-1">Lihat daftar paket Umroh & Haji beserta jadwal kloter terkini.</flux:text>
                <div class="mt-4">
                    <flux:button size="sm" href="{{ route('packages.index') }}">Jelajahi Paket</flux:button>
                </div>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="lg">Cek Status Booking</flux:heading>
                <flux:text class="mt-1">Lacak progres pembayaran dan dokumen menggunakan kode booking.</flux:text>
                <div class="mt-4">
                    <flux:button size="sm" href="{{ route('booking.track') }}">Cek Booking</flux:button>
                </div>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="lg">Portal Sesuai Peran</flux:heading>
                <flux:text class="mt-1">Masuk langsung ke ruang kerja {{ auth()->user()->role->label() }} Anda.</flux:text>
                <div class="mt-4">
                    <flux:button size="sm" variant="primary" href="{{ auth()->user()->portalRoute() }}" wire:navigate>
                        Masuk Portal
                    </flux:button>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
