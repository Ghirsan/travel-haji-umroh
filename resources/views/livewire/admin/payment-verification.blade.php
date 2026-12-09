@use('App\Support\Money')

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <flux:heading size="xl">Verifikasi Pembayaran</flux:heading>
            <flux:text>Periksa bukti transfer jamaah. Saat disetujui, saldo booking terupdate dan komisi Mitra otomatis disetujui.</flux:text>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['pending' => "Menunggu ($pendingCount)", 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', '' => 'Semua'] as $val => $label)
                <flux:button
                    size="sm"
                    :variant="$statusFilter === $val ? 'primary' : 'outline'"
                    wire:click="$set('statusFilter', '{{ $val }}')"
                >
                    {{ $label }}
                </flux:button>
            @endforeach
        </div>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-zinc-200 bg-zinc-50 text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/50">
                <tr>
                    <th class="px-4 py-3">Kode Booking</th>
                    <th class="px-4 py-3">Jamaah &amp; Paket</th>
                    <th class="px-4 py-3">Jenis &amp; Bank</th>
                    <th class="px-4 py-3">Nominal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse ($payments as $payment)
                    <tr wire:key="pay-{{ $payment->id }}">
                        <td class="px-4 py-3 font-mono font-bold text-emerald-800 dark:text-emerald-400">
                            {{ $payment->booking->booking_code }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-zinc-900 dark:text-white">{{ $payment->booking->user->name }}</p>
                            <p class="text-[11px] text-zinc-500">{{ $payment->booking->departure->kloter_code }} • {{ Str::limit($payment->booking->departure->package->title, 28) }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $payment->payment_type->label() }}</p>
                            <p class="text-[11px] text-zinc-500">{{ $payment->bank_name }} (a.n. {{ $payment->sender_name }})</p>
                        </td>
                        <td class="px-4 py-3 font-bold text-zinc-900 dark:text-white">{{ Money::rupiah($payment->amount) }}</td>
                        <td class="px-4 py-3">
                            <flux:badge :color="$payment->status->badgeColor()" size="sm">{{ $payment->status->label() }}</flux:badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-1.5">
                                <flux:button size="xs" variant="ghost" wire:click="previewPayment({{ $payment->id }})">Detail</flux:button>
                                @if ($payment->status === \App\Enums\PaymentStatus::Pending)
                                    <flux:button size="xs" variant="primary" wire:click="approve({{ $payment->id }})">Verifikasi</flux:button>
                                    <flux:button size="xs" variant="danger" wire:click="reject({{ $payment->id }})">Tolak</flux:button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-zinc-400">Tidak ada data pembayaran pada filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <flux:modal wire:model="showPreviewModal" class="max-w-md">
        @if ($previewPayment)
            <div class="space-y-4">
                <flux:heading size="lg">Detail Pembayaran {{ $previewPayment->booking->booking_code }}</flux:heading>
                <div class="space-y-2 rounded-xl bg-zinc-50 p-4 text-xs dark:bg-zinc-800">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Pengirim</span>
                        <span class="font-semibold">{{ $previewPayment->sender_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Bank</span>
                        <span class="font-semibold">{{ $previewPayment->bank_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Nominal</span>
                        <span class="font-bold text-emerald-800">{{ Money::rupiah($previewPayment->amount) }}</span>
                    </div>
                    @if ($previewPayment->notes)
                        <p class="border-t border-zinc-200 pt-2 text-zinc-600 dark:border-zinc-700">{{ $previewPayment->notes }}</p>
                    @endif
                </div>

                @if ($previewPayment->proofUrl())
                    <img src="{{ $previewPayment->proofUrl() }}" alt="Bukti Transfer" class="max-h-64 w-full rounded-xl border object-contain" />
                @else
                    <div class="rounded-xl border border-dashed border-zinc-300 p-4 text-center text-xs text-zinc-500">
                        Lampiran gambar tidak disertakan (Simulasi Mutasi Bank).
                    </div>
                @endif

                <div class="flex justify-end gap-2">
                    <flux:button variant="ghost" wire:click="$set('showPreviewModal', false)">Tutup</flux:button>
                    @if ($previewPayment->status === \App\Enums\PaymentStatus::Pending)
                        <flux:button variant="danger" wire:click="reject({{ $previewPayment->id }})">Tolak</flux:button>
                        <flux:button variant="primary" wire:click="approve({{ $previewPayment->id }})">Setujui &amp; Verifikasi</flux:button>
                    @endif
                </div>
            </div>
        @endif
    </flux:modal>
</div>

