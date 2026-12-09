@use('App\Support\Money')

<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="text-center">
        <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Layanan Mandiri Jamaah</p>
        <h1 class="mt-1 font-display text-3xl font-bold text-emerald-950">Cek Status Booking &amp; Dokumen</h1>
        <p class="mt-2 text-sm text-zinc-600">
            Masukkan kode booking Anda untuk melihat progres pembayaran, jadwal kloter, dan kesiapan dokumen jamaah.
        </p>
    </div>

    <form wire:submit="findBooking" class="mx-auto mt-8 flex max-w-xl gap-3 rounded-2xl border border-zinc-200 bg-white p-3 shadow-xs">
        <flux:input
            wire:model="code"
            placeholder="Masukkan kode booking (contoh: NHT-202612-DEMO)"
            class="flex-1"
        />
        <flux:button type="submit" variant="primary">Cek Status</flux:button>
    </form>

    @if (config('travel.demo_mode'))
        <div class="mt-3 text-center text-xs text-zinc-500">
            Contoh kode booking demo:
            <button type="button" wire:click="useDemoCode('NHT-202612-DEMO')" class="font-mono font-semibold text-emerald-800 underline">NHT-202612-DEMO</button>
            atau
            <button type="button" wire:click="useDemoCode('NHT-202611-8821')" class="font-mono font-semibold text-emerald-800 underline">NHT-202611-8821</button>
        </div>
    @endif

    @if ($searched && $booking === null)
        <div class="mt-8 rounded-2xl border border-dashed border-zinc-300 bg-white p-8 text-center">
            <flux:heading size="lg">Kode Booking Tidak Ditemukan</flux:heading>
            <flux:text class="mt-1">Pastikan kode booking yang Anda masukkan sudah benar, contoh: NHT-202612-DEMO.</flux:text>
        </div>
    @elseif ($booking !== null)
        <div class="mt-8 space-y-6 rounded-2xl border border-zinc-200 bg-white p-6 shadow-xs">
            <div class="flex flex-col justify-between gap-4 border-b border-zinc-100 pb-5 sm:flex-row sm:items-center">
                <div>
                    <span class="font-mono text-xs font-bold text-emerald-800">{{ $booking->booking_code }}</span>
                    <h2 class="mt-1 font-display text-xl font-bold text-zinc-900">{{ $booking->departure->package->title }}</h2>
                    <p class="text-xs text-zinc-500">
                        Kloter {{ $booking->departure->kloter_code }} • Berangkat {{ $booking->departure->departure_date->translatedFormat('d M Y') }} ({{ $booking->departure->embarkation_city }})
                    </p>
                </div>
                <flux:badge :color="$booking->status->badgeColor()" size="lg">
                    {{ $booking->status->label() }}
                </flux:badge>
            </div>

            {{-- Payment Progress --}}
            <div>
                <div class="flex items-center justify-between text-sm">
                    <span class="font-medium text-zinc-600">Progres Pembayaran ({{ $booking->paymentProgressPercent() }}%)</span>
                    <span class="font-bold text-emerald-900">
                        {{ Money::rupiah($booking->paid_amount) }} / {{ Money::rupiah($booking->total_amount) }}
                    </span>
                </div>
                <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-zinc-100">
                    <div class="h-full rounded-full bg-emerald-700 transition-all" style="width: {{ $booking->paymentProgressPercent() }}%"></div>
                </div>
                <p class="mt-2 text-xs text-zinc-500">
                    Sisa tagihan: <strong>{{ Money::rupiah($booking->remainingAmount()) }}</strong>
                </p>
            </div>

            {{-- Pilgrims & Document Status --}}
            <div>
                <h3 class="text-sm font-bold text-zinc-900">Daftar Jamaah ({{ $booking->pax_count }} Orang)</h3>
                <div class="mt-3 divide-y divide-zinc-100 rounded-xl border border-zinc-200">
                    @foreach ($booking->pilgrims as $pilgrim)
                        <div class="flex items-center justify-between p-3.5 text-sm">
                            <div>
                                <p class="font-semibold text-zinc-900">{{ $pilgrim->full_name }}</p>
                                <p class="text-xs text-zinc-500">NIK: {{ $pilgrim->nik }} • {{ $pilgrim->gender }}</p>
                            </div>
                            <flux:badge color="emerald" size="sm">
                                Dokumen {{ $pilgrim->completedDocumentsCount() }}/{{ $pilgrim->totalDocumentsCount() }}
                            </flux:badge>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

