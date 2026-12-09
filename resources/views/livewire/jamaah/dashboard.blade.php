@use('App\Support\Money')

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <flux:heading size="xl">Portal Jamaah</flux:heading>
            <flux:text>Pantau status booking, jadwal manasik, pelunasan, dan kelengkapan dokumen keberangkatan Anda.</flux:text>
        </div>
        <flux:button variant="primary" href="{{ route('packages.index') }}">
            + Daftar Paket Lainnya
        </flux:button>
    </div>

    @forelse ($bookings as $booking)
        <div wire:key="jamaah-booking-{{ $booking->id }}" class="space-y-6 rounded-2xl border border-zinc-200 bg-white p-6 shadow-xs dark:border-zinc-700 dark:bg-zinc-900">
            {{-- Header --}}
            <div class="flex flex-col justify-between gap-4 border-b border-zinc-100 pb-4 sm:flex-row sm:items-center dark:border-zinc-800">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-bold text-emerald-800 dark:text-emerald-400">{{ $booking->booking_code }}</span>
                        <flux:badge :color="$booking->status->badgeColor()" size="sm">{{ $booking->status->label() }}</flux:badge>
                        <flux:badge :color="$booking->room_type->badgeColor()" size="sm">{{ $booking->room_type->shortLabel() }} • {{ $booking->pax_count }} Pax</flux:badge>
                    </div>
                    <h2 class="mt-1.5 font-display text-xl font-bold text-zinc-900 dark:text-white">
                        {{ $booking->departure->package->title }}
                    </h2>
                    <p class="text-xs text-zinc-500">
                        Kloter {{ $booking->departure->kloter_code }} • Berangkat {{ $booking->departure->departure_date->translatedFormat('d M Y') }} ({{ $booking->departure->embarkation_city }})
                    </p>
                </div>

                @if ($booking->remainingAmount() > 0)
                    <flux:button variant="primary" wire:click="openPaymentModal({{ $booking->id }})">
                        Upload Bukti Transfer
                    </flux:button>
                @endif
            </div>

            {{-- Payment & Manasik Summary --}}
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-zinc-100 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/50 md:col-span-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-zinc-600 dark:text-zinc-300">Progres Pelunasan ({{ $booking->paymentProgressPercent() }}%)</span>
                        <span class="font-bold text-emerald-800 dark:text-emerald-400">
                            {{ Money::rupiah($booking->paid_amount) }} / {{ Money::rupiah($booking->total_amount) }}
                        </span>
                    </div>
                    <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700">
                        <div class="h-full rounded-full bg-emerald-700" style="width: {{ $booking->paymentProgressPercent() }}%"></div>
                    </div>
                    <div class="mt-2 flex justify-between text-xs text-zinc-500">
                        <span>DP Minimal: {{ Money::rupiah($booking->dp_required) }}</span>
                        <span>Sisa Tagihan: <strong>{{ Money::rupiah($booking->remainingAmount()) }}</strong></span>
                    </div>
                </div>

                <div class="rounded-xl border border-amber-200/70 bg-amber-50/60 p-4 dark:border-amber-900/50 dark:bg-amber-950/30">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-800 dark:text-amber-300">Jadwal Manasik</p>
                    @if ($booking->departure->manasik_date)
                        <p class="mt-1 text-sm font-bold text-zinc-900 dark:text-white">{{ $booking->departure->manasik_date->translatedFormat('d M Y') }}</p>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400">{{ $booking->departure->manasik_location }}</p>
                    @else
                        <p class="mt-1 text-xs text-zinc-500">Akan diinformasikan admin kloter.</p>
                    @endif
                </div>
            </div>

            {{-- Document Checklist per Pilgrim --}}
            <div>
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white">Checklist Kelengkapan Dokumen Jamaah</h3>
                <p class="text-xs text-zinc-500">Centang dokumen yang sudah Anda siapkan/serahkan ke kantor {{ config('travel.brand_name') }}.</p>

                <div class="mt-3 grid gap-4 md:grid-cols-2">
                    @foreach ($booking->pilgrims as $pilgrim)
                        <div wire:key="pilgrim-docs-{{ $pilgrim->id }}" class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                            <div class="mb-3 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-zinc-900 dark:text-white">{{ $pilgrim->full_name }}</p>
                                    <p class="text-xs text-zinc-500">NIK: {{ $pilgrim->nik }}</p>
                                </div>
                                <flux:badge color="emerald" size="sm">
                                    {{ $pilgrim->completedDocumentsCount() }}/{{ $pilgrim->totalDocumentsCount() }}
                                </flux:badge>
                            </div>
                            <div class="space-y-2">
                                @foreach ($documentLabels as $docKey => $docLabel)
                                    @php $checked = (bool) ($pilgrim->document_checklist[$docKey] ?? false); @endphp
                                    <label class="flex cursor-pointer items-center gap-2.5 text-xs">
                                        <input
                                            type="checkbox"
                                            wire:click="toggleDocument({{ $pilgrim->id }}, '{{ $docKey }}')"
                                            @checked($checked)
                                            class="size-4 rounded border-zinc-300 text-emerald-700 focus:ring-emerald-600"
                                        />
                                        <span class="{{ $checked ? 'text-emerald-800 line-through dark:text-emerald-400' : 'text-zinc-700 dark:text-zinc-300' }}">
                                            {{ $docLabel }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Payment History --}}
            <div>
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white">Riwayat Pembayaran</h3>
                <div class="mt-2 overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-zinc-200 text-zinc-500 dark:border-zinc-700">
                            <tr>
                                <th class="py-2 pr-4">Tanggal</th>
                                <th class="py-2 pr-4">Jenis</th>
                                <th class="py-2 pr-4">Bank / Pengirim</th>
                                <th class="py-2 pr-4">Nominal</th>
                                <th class="py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @forelse ($booking->payments as $payment)
                                <tr>
                                    <td class="py-2.5 pr-4">{{ $payment->created_at?->translatedFormat('d M Y H:i') }}</td>
                                    <td class="py-2.5 pr-4">{{ $payment->payment_type->label() }}</td>
                                    <td class="py-2.5 pr-4">{{ $payment->bank_name }} ({{ $payment->sender_name }})</td>
                                    <td class="py-2.5 pr-4 font-semibold">{{ Money::rupiah($payment->amount) }}</td>
                                    <td class="py-2.5">
                                        <flux:badge :color="$payment->status->badgeColor()" size="sm">{{ $payment->status->label() }}</flux:badge>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-zinc-400">Belum ada pembayaran yang dikirim.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-dashed border-zinc-300 bg-white p-12 text-center dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">Belum Ada Pendaftaran Paket</flux:heading>
            <flux:text class="mt-1">Anda belum memiliki booking aktif. Pilih paket Umroh atau Haji untuk memulai pendaftaran.</flux:text>
            <div class="mt-4">
                <flux:button variant="primary" href="{{ route('packages.index') }}">Jelajahi Katalog Paket</flux:button>
            </div>
        </div>
    @endforelse

    {{-- Upload Payment Proof Modal --}}
    <flux:modal wire:model="showPaymentModal" class="max-w-lg">
        <form wire:submit="submitPayment" class="space-y-4">
            <div>
                <flux:heading size="lg">Upload Bukti Pembayaran</flux:heading>
                <flux:text>Transfer ke rekening resmi {{ config('travel.company_name') }} lalu kirim konfirmasi di bawah ini.</flux:text>
            </div>

            <div class="grid gap-2 rounded-xl bg-zinc-50 p-3 text-xs dark:bg-zinc-800">
                @foreach (config('travel.bank_accounts') as $bank)
                    <div class="flex justify-between">
                        <span class="font-medium">{{ $bank['bank_name'] }}</span>
                        <span class="font-mono font-bold">{{ $bank['account_number'] }}</span>
                    </div>
                @endforeach
            </div>

            <flux:select wire:model="paymentType" label="Jenis Pembayaran">
                @foreach ($paymentTypes as $pt)
                    <option value="{{ $pt->value }}">{{ $pt->label() }}</option>
                @endforeach
            </flux:select>

            <flux:input wire:model="paymentAmount" type="number" label="Nominal Transfer (Rp)" required />
            <flux:input wire:model="bankName" label="Bank Tujuan / Asal" required />
            <flux:input wire:model="senderName" label="Nama Pengirim di Rekening" required />

            <div>
                <flux:label>Foto / Screenshot Bukti Transfer (Opsional untuk Demo)</flux:label>
                <input type="file" wire:model="proofFile" accept="image/*" class="mt-1 block w-full text-xs text-zinc-500 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-800" />
                @error('proofFile') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <flux:textarea wire:model="paymentNotes" label="Catatan (Opsional)" rows="2" />

            <div class="flex justify-end gap-2 pt-2">
                <flux:button type="button" variant="ghost" wire:click="$set('showPaymentModal', false)">Batal</flux:button>
                <flux:button type="submit" variant="primary">Kirim Konfirmasi</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

