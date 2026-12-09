@use('App\Support\Money')

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <flux:heading size="xl">Dashboard Admin Travel</flux:heading>
            <flux:text>Ringkasan operasional jamaah, kloter keberangkatan, pembayaran, dan komisi mitra.</flux:text>
        </div>
        <div class="flex gap-2">
            <flux:button variant="outline" href="{{ route('admin.payments') }}" wire:navigate>
                Verifikasi Pembayaran ({{ $pendingPaymentsCount }})
            </flux:button>
            <flux:button variant="primary" href="{{ route('admin.packages') }}" wire:navigate>
                Kelola Paket &amp; Kloter
            </flux:button>
        </div>
    </div>

    {{-- 4 KPI Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <p class="text-xs font-medium text-zinc-500">Total Jamaah Terdaftar</p>
            <p class="mt-2 font-display text-3xl font-bold text-emerald-950 dark:text-white">{{ $totalPilgrims }}</p>
            <p class="mt-1 text-xs text-emerald-700 dark:text-emerald-400">Aktif dalam manifest</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <p class="text-xs font-medium text-zinc-500">Pendapatan Terverifikasi</p>
            <p class="mt-2 font-display text-2xl font-bold text-emerald-900 dark:text-emerald-400">{{ Money::rupiah($verifiedRevenue) }}</p>
            <p class="mt-1 text-xs text-zinc-500">Akumulasi DP &amp; pelunasan</p>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 dark:border-amber-900/50 dark:bg-amber-950/20">
            <p class="text-xs font-medium text-amber-800 dark:text-amber-300">Menunggu Verifikasi</p>
            <p class="mt-2 font-display text-3xl font-bold text-amber-700 dark:text-amber-400">{{ $pendingPaymentsCount }}</p>
            <p class="mt-1 text-xs text-amber-700/80">Bukti transfer perlu dicek</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <p class="text-xs font-medium text-zinc-500">Kloter Keberangkatan Aktif</p>
            <p class="mt-2 font-display text-3xl font-bold text-zinc-900 dark:text-white">{{ $activeDeparturesCount }}</p>
            <p class="mt-1 text-xs text-zinc-500">Jadwal mendatang</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Upcoming Departures Capacity --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900 lg:col-span-5">
            <div class="flex items-center justify-between">
                <flux:heading size="lg">Kapasitas Kloter Terdekat</flux:heading>
                <flux:link href="{{ route('admin.packages') }}" wire:navigate class="text-xs">Semua</flux:link>
            </div>
            <div class="mt-4 space-y-4">
                @foreach ($upcomingDepartures as $dep)
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <div>
                                <span class="font-mono font-bold text-emerald-900 dark:text-emerald-400">{{ $dep->kloter_code }}</span>
                                <span class="ms-1 text-zinc-600 dark:text-zinc-300">{{ Str::limit($dep->package->title, 26) }}</span>
                            </div>
                            <span class="font-semibold">{{ $dep->seats_taken }}/{{ $dep->quota }}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                            <div class="h-full rounded-full bg-emerald-700" style="width: {{ $dep->occupancyPercent() }}%"></div>
                        </div>
                        <div class="flex justify-between text-[11px] text-zinc-400">
                            <span>{{ $dep->departure_date->translatedFormat('d M Y') }} • {{ $dep->embarkation_city }}</span>
                            <span>Sisa {{ $dep->remainingSeats() }} seat</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Bookings --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900 lg:col-span-7">
            <div class="flex items-center justify-between">
                <flux:heading size="lg">Pendaftaran Terbaru</flux:heading>
                <flux:link href="{{ route('admin.manifest') }}" wire:navigate class="text-xs">Lihat Manifest</flux:link>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-zinc-200 text-zinc-500 dark:border-zinc-700">
                        <tr>
                            <th class="py-2 pr-3">Kode</th>
                            <th class="py-2 pr-3">Pendaftar</th>
                            <th class="py-2 pr-3">Kloter</th>
                            <th class="py-2 pr-3">Total</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($recentBookings as $booking)
                            <tr>
                                <td class="py-2.5 pr-3 font-mono font-bold text-emerald-800 dark:text-emerald-400">{{ $booking->booking_code }}</td>
                                <td class="py-2.5 pr-3">
                                    <p class="font-medium text-zinc-900 dark:text-white">{{ $booking->user->name }}</p>
                                    @if ($booking->agentProfile)
                                        <p class="text-[11px] text-amber-700">Ref: {{ $booking->agentProfile->referral_code }}</p>
                                    @endif
                                </td>
                                <td class="py-2.5 pr-3">{{ $booking->departure->kloter_code }} ({{ $booking->pax_count }} pax)</td>
                                <td class="py-2.5 pr-3 font-semibold">{{ Money::rupiah($booking->total_amount) }}</td>
                                <td class="py-2.5">
                                    <flux:badge :color="$booking->status->badgeColor()" size="sm">{{ $booking->status->label() }}</flux:badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

