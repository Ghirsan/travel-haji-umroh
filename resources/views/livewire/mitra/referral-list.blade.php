@use('App\Support\Money')

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <flux:heading size="xl">Daftar Jamaah Referral</flux:heading>
            <flux:text>Seluruh booking yang masuk menggunakan kode referral <strong>{{ $agent->referral_code }}</strong>.</flux:text>
        </div>
    </div>

    <div class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari kode booking atau nama pendaftar..." icon="magnifying-glass" />
    </div>

    <div class="overflow-x-auto rounded-2xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-zinc-200 bg-zinc-50 text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/50">
                <tr>
                    <th class="px-4 py-3">Kode Booking</th>
                    <th class="px-4 py-3">Pendaftar</th>
                    <th class="px-4 py-3">Paket &amp; Kloter</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Status Booking</th>
                    <th class="px-4 py-3">Estimasi / Status Komisi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse ($bookings as $booking)
                    <tr wire:key="mitra-ref-{{ $booking->id }}">
                        <td class="px-4 py-3 font-mono font-bold text-emerald-800 dark:text-emerald-400">{{ $booking->booking_code }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold">{{ $booking->user->name }}</p>
                            <p class="text-[11px] text-zinc-500">{{ $booking->contact_phone }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $booking->departure->package->title }}</p>
                            <p class="text-[11px] text-zinc-500">{{ $booking->departure->kloter_code }} • {{ $booking->departure->departure_date->translatedFormat('d M Y') }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $booking->pax_count }} Pax ({{ $booking->room_type->shortLabel() }})</td>
                        <td class="px-4 py-3">
                            <flux:badge :color="$booking->status->badgeColor()" size="sm">{{ $booking->status->label() }}</flux:badge>
                        </td>
                        <td class="px-4 py-3">
                            @if ($booking->commission)
                                <p class="font-bold text-emerald-800 dark:text-emerald-400">{{ Money::rupiah($booking->commission->amount) }}</p>
                                <flux:badge :color="$booking->commission->status->badgeColor()" size="sm">{{ $booking->commission->status->label() }}</flux:badge>
                            @else
                                <p class="text-zinc-500">Potensi: {{ Money::rupiah($booking->departure->package->agent_commission_amount * $booking->pax_count) }}</p>
                                <span class="text-[11px] text-amber-700">Menunggu Verifikasi DP</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-zinc-400">Belum ada data referral ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

