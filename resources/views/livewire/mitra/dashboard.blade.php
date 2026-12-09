@use('App\Support\Money')

<div class="space-y-6">
    <div>
        <flux:heading size="xl">Dashboard Mitra Travel</flux:heading>
        <flux:text>Kelola link referral Anda, pantau pendaftaran jamaah, dan lihat komisi yang siap dicairkan.</flux:text>
    </div>

    {{-- Unique Referral Link Card --}}
    <div
        x-data="{ copied: false, url: @js($referralUrl) }"
        class="rounded-2xl border border-emerald-900/15 bg-gradient-to-r from-emerald-950 via-emerald-900 to-emerald-800 p-6 text-white shadow-sm"
    >
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-amber-400/20 px-2.5 py-0.5 text-xs font-semibold text-amber-300">
                        Tier {{ $agent->tierLabel() }}
                    </span>
                    <span class="font-mono text-xs text-emerald-200">Kode: {{ $agent->referral_code }}</span>
                </div>
                <h2 class="mt-2 font-display text-xl font-bold">Link Referral Resmi Anda</h2>
                <p class="mt-1 text-xs text-emerald-100/80">
                    Bagikan link berikut ke calon jamaah. Setiap pendaftaran otomatis tercatat atas nama Anda.
                </p>
                <div class="mt-3 rounded-xl bg-black/25 px-3.5 py-2 font-mono text-xs text-amber-200 break-all">
                    {{ $referralUrl }}
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="navigator.clipboard.writeText(url); copied = true; setTimeout(() => copied = false, 2000)"
                    class="rounded-xl bg-amber-400 px-4 py-2.5 text-xs font-bold text-emerald-950 transition hover:bg-amber-300"
                >
                    <span x-show="!copied">Salin Link Referral</span>
                    <span x-show="copied" x-cloak>Link Tersalin!</span>
                </button>
                <a
                    href="https://wa.me/?text={{ urlencode('Assalamu\'alaikum, yuk cek jadwal paket Umroh & Haji resmi ' . config('travel.brand_name') . ' di link berikut: ' . $referralUrl) }}"
                    target="_blank"
                    class="rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20"
                >
                    Bagikan ke WhatsApp
                </a>
            </div>
        </div>
    </div>

    {{-- 4 KPI Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <p class="text-xs font-medium text-zinc-500">Total Jamaah Referral</p>
            <p class="mt-2 font-display text-3xl font-bold text-emerald-950 dark:text-white">{{ $totalPaxReferred }}</p>
            <p class="mt-1 text-xs text-zinc-500">Dari {{ $agent->bookings->count() }} kode booking</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <p class="text-xs font-medium text-zinc-500">Komisi Menunggu DP</p>
            <p class="mt-2 font-display text-2xl font-bold text-zinc-700 dark:text-zinc-300">{{ Money::rupiah($pendingCommission) }}</p>
            <p class="mt-1 text-xs text-zinc-400">Aktif setelah DP terverifikasi</p>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 dark:border-amber-900/50 dark:bg-amber-950/20">
            <p class="text-xs font-medium text-amber-800 dark:text-amber-300">Komisi Siap Cair</p>
            <p class="mt-2 font-display text-2xl font-bold text-amber-700 dark:text-amber-400">{{ Money::rupiah($approvedCommission) }}</p>
            <p class="mt-1 text-xs text-amber-700/80">Menunggu transfer admin</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <p class="text-xs font-medium text-zinc-500">Total Komisi Cair</p>
            <p class="mt-2 font-display text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ Money::rupiah($paidCommission) }}</p>
            <p class="mt-1 text-xs text-zinc-500">{{ $agent->bank_name }}</p>
        </div>
    </div>

    {{-- Recent Referrals --}}
    <div class="rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="flex items-center justify-between">
            <flux:heading size="lg">Jamaah Referral Terbaru</flux:heading>
            <flux:link href="{{ route('mitra.referrals') }}" wire:navigate class="text-xs">Lihat Semua</flux:link>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-zinc-200 text-zinc-500 dark:border-zinc-700">
                    <tr>
                        <th class="py-2 pr-4">Kode Booking</th>
                        <th class="py-2 pr-4">Pendaftar</th>
                        <th class="py-2 pr-4">Paket &amp; Pax</th>
                        <th class="py-2 pr-4">Status Booking</th>
                        <th class="py-2">Komisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td class="py-3 pr-4 font-mono font-bold text-emerald-800 dark:text-emerald-400">{{ $booking->booking_code }}</td>
                            <td class="py-3 pr-4 font-medium">{{ $booking->user->name }}</td>
                            <td class="py-3 pr-4">{{ $booking->departure->package->title }} ({{ $booking->pax_count }} pax)</td>
                            <td class="py-3 pr-4">
                                <flux:badge :color="$booking->status->badgeColor()" size="sm">{{ $booking->status->label() }}</flux:badge>
                            </td>
                            <td class="py-3">
                                @if ($booking->commission)
                                    <span class="font-bold">{{ Money::rupiah($booking->commission->amount) }}</span>
                                    <flux:badge :color="$booking->commission->status->badgeColor()" size="sm" class="ms-1">
                                        {{ $booking->commission->status->label() }}
                                    </flux:badge>
                                @else
                                    <span class="text-zinc-400">Menunggu DP</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-zinc-400">Belum ada jamaah yang mendaftar lewat link Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

