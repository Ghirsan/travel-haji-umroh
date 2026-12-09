<div class="space-y-6">
    <div>
        <flux:heading size="xl">Manifest Jamaah</flux:heading>
        <flux:text>Daftar seluruh jamaah terdaftar beserta nomor paspor, status pembayaran booking, dan kesiapan dokumen.</flux:text>
    </div>

    <div class="grid gap-3 rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900 md:grid-cols-12">
        <div class="md:col-span-6">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama jamaah, NIK, paspor, atau kode booking..." icon="magnifying-glass" />
        </div>
        <div class="md:col-span-6">
            <flux:select wire:model.live="departureId">
                <option value="">Semua Kloter Keberangkatan</option>
                @foreach ($departures as $dep)
                    <option value="{{ $dep->id }}">{{ $dep->kloter_code }} — {{ $dep->package->title }} ({{ $dep->departure_date->translatedFormat('d M Y') }})</option>
                @endforeach
            </flux:select>
        </div>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-zinc-200 bg-zinc-50 text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/50">
                <tr>
                    <th class="px-4 py-3">Nama Jamaah</th>
                    <th class="px-4 py-3">NIK / Paspor</th>
                    <th class="px-4 py-3">Kode Booking</th>
                    <th class="px-4 py-3">Kloter &amp; Kamar</th>
                    <th class="px-4 py-3">Status Bayar</th>
                    <th class="px-4 py-3">Kesiapan Dokumen</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse ($pilgrims as $pilgrim)
                    <tr wire:key="manifest-{{ $pilgrim->id }}">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-zinc-900 dark:text-white">{{ $pilgrim->full_name }}</p>
                            <p class="text-[11px] text-zinc-500">{{ $pilgrim->gender }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-mono">{{ $pilgrim->nik }}</p>
                            <p class="text-[11px] text-zinc-500">Paspor: {{ $pilgrim->passport_number ?: 'Belum diinput' }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono font-bold text-emerald-800 dark:text-emerald-400">
                            {{ $pilgrim->booking->booking_code }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $pilgrim->booking->departure->kloter_code }}</p>
                            <p class="text-[11px] text-zinc-500">{{ $pilgrim->booking->room_type->shortLabel() }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <flux:badge :color="$pilgrim->booking->status->badgeColor()" size="sm">
                                {{ $pilgrim->booking->status->label() }}
                            </flux:badge>
                        </td>
                        <td class="px-4 py-3">
                            <flux:badge :color="$pilgrim->completedDocumentsCount() === $pilgrim->totalDocumentsCount() ? 'emerald' : 'amber'" size="sm">
                                {{ $pilgrim->completedDocumentsCount() }}/{{ $pilgrim->totalDocumentsCount() }} Berkas
                            </flux:badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-zinc-400">Tidak ada data jamaah yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

