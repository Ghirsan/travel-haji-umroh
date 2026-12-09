@use('App\Support\Money')

<div class="space-y-6">
    <div>
        <flux:heading size="xl">Manajemen Mitra &amp; Komisi</flux:heading>
        <flux:text>Pantau performa agen/mitra resmi serta proses pencairan komisi per booking jamaah.</flux:text>
    </div>

    {{-- Agent Cards --}}
    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($agents as $agent)
            <div wire:key="agent-{{ $agent->id }}" class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="font-display text-lg font-bold text-zinc-900 dark:text-white">{{ $agent->user->name }}</p>
                        <p class="text-xs text-zinc-500">{{ $agent->user->email }} • {{ $agent->bank_name }} ({{ $agent->bank_account_number }})</p>
                    </div>
                    <flux:badge color="amber" size="sm">{{ $agent->referral_code }}</flux:badge>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-3 border-t border-zinc-100 pt-4 text-xs dark:border-zinc-800">
                    <div>
                        <span class="text-zinc-400">Booking Referral</span>
                        <p class="mt-0.5 text-base font-bold">{{ $agent->bookings->count() }}</p>
                    </div>
                    <div>
                        <span class="text-zinc-400">Komisi Siap Cair</span>
                        <p class="mt-0.5 text-base font-bold text-amber-700">
                            {{ Money::rupiah((int) $agent->commissions->where('status', \App\Enums\CommissionStatus::Approved)->sum('amount')) }}
                        </p>
                    </div>
                    <div>
                        <span class="text-zinc-400">Sudah Dicairkan</span>
                        <p class="mt-0.5 text-base font-bold text-emerald-700">
                            {{ Money::rupiah((int) $agent->commissions->where('status', \App\Enums\CommissionStatus::Paid)->sum('amount')) }}
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Commissions Payout Table --}}
    <div class="rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading size="lg">Daftar Komisi Referral</flux:heading>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-zinc-200 text-zinc-500 dark:border-zinc-700">
                    <tr>
                        <th class="py-2 pr-4">Mitra</th>
                        <th class="py-2 pr-4">Kode Booking</th>
                        <th class="py-2 pr-4">Paket &amp; Pax</th>
                        <th class="py-2 pr-4">Nominal Komisi</th>
                        <th class="py-2 pr-4">Status</th>
                        <th class="py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($commissions as $commission)
                        <tr wire:key="comm-{{ $commission->id }}">
                            <td class="py-3 pr-4 font-semibold">{{ $commission->agentProfile->user->name }}</td>
                            <td class="py-3 pr-4 font-mono font-bold text-emerald-800 dark:text-emerald-400">{{ $commission->booking->booking_code }}</td>
                            <td class="py-3 pr-4">{{ $commission->booking->departure->package->title }} ({{ $commission->booking->pax_count }} pax)</td>
                            <td class="py-3 pr-4 font-bold">{{ Money::rupiah($commission->amount) }}</td>
                            <td class="py-3 pr-4">
                                <flux:badge :color="$commission->status->badgeColor()" size="sm">{{ $commission->status->label() }}</flux:badge>
                            </td>
                            <td class="py-3 text-right">
                                @if ($commission->status === \App\Enums\CommissionStatus::Approved)
                                    <flux:button size="xs" variant="primary" wire:click="markPaid({{ $commission->id }})">
                                        Tandai Cair
                                    </flux:button>
                                @elseif ($commission->paid_at)
                                    <span class="text-[11px] text-zinc-400">Cair {{ $commission->paid_at->translatedFormat('d M Y') }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

