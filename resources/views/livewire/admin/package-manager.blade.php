@use('App\Support\Money')

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <flux:heading size="xl">Manajemen Paket &amp; Kloter</flux:heading>
            <flux:text>Kelola daftar paket Umroh/Haji, harga kamar Quad/Triple/Double, serta jadwal keberangkatan.</flux:text>
        </div>
        <flux:button variant="primary" wire:click="openCreatePackage">
            + Tambah Paket Baru
        </flux:button>
    </div>

    <div class="space-y-4">
        @foreach ($packages as $package)
            <div wire:key="admin-pkg-{{ $package->id }}" class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-xs dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex flex-col justify-between gap-4 border-b border-zinc-100 pb-4 md:flex-row md:items-center dark:border-zinc-800">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <flux:badge :color="$package->category->badgeColor()" size="sm">{{ $package->category->label() }}</flux:badge>
                            <flux:badge :color="$package->is_active ? 'emerald' : 'zinc'" size="sm">
                                {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                            </flux:badge>
                            <span class="text-xs text-zinc-500">{{ $package->duration_days }} Hari • {{ $package->airline }}</span>
                        </div>
                        <h2 class="mt-1.5 font-display text-lg font-bold text-zinc-900 dark:text-white">{{ $package->title }}</h2>
                        <p class="text-xs text-zinc-500">
                            Quad: <strong>{{ Money::rupiah($package->price_quad) }}</strong> •
                            Triple: {{ Money::rupiah($package->price_triple) }} •
                            Double: {{ Money::rupiah($package->price_double) }} •
                            Komisi Mitra: <span class="text-amber-700">{{ Money::rupiah($package->agent_commission_amount) }}/pax</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <flux:button size="sm" variant="outline" wire:click="openCreateDeparture({{ $package->id }})">+ Tambah Kloter</flux:button>
                        <flux:button size="sm" variant="ghost" wire:click="openEditPackage({{ $package->id }})">Edit</flux:button>
                        <flux:button size="sm" variant="ghost" wire:click="togglePackageActive({{ $package->id }})">
                            {{ $package->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </flux:button>
                    </div>
                </div>

                {{-- Departures List --}}
                <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($package->departures as $dep)
                        <div class="flex items-center justify-between rounded-xl border border-zinc-100 bg-zinc-50 px-3 py-2 text-xs dark:border-zinc-800 dark:bg-zinc-800/50">
                            <div>
                                <span class="font-mono font-bold text-emerald-800 dark:text-emerald-400">{{ $dep->kloter_code }}</span>
                                <p class="text-zinc-600 dark:text-zinc-300">{{ $dep->departure_date->translatedFormat('d M Y') }} • {{ $dep->embarkation_city }}</p>
                            </div>
                            <div class="text-right">
                                <flux:badge :color="$dep->status->badgeColor()" size="sm">{{ $dep->seats_taken }}/{{ $dep->quota }}</flux:badge>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-zinc-400">Belum ada kloter dijadwalkan.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>

    {{-- Package Modal --}}
    <flux:modal wire:model="showPackageModal" class="max-w-2xl">
        <form wire:submit="savePackage" class="space-y-4">
            <flux:heading size="lg">{{ $editingPackageId ? 'Edit Paket' : 'Tambah Paket Baru' }}</flux:heading>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <flux:input wire:model="title" label="Nama Paket" required />
                </div>
                <div class="sm:col-span-2">
                    <flux:input wire:model="subtitle" label="Subjudul Singkat" />
                </div>
                <flux:select wire:model="category" label="Kategori">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="durationDays" type="number" label="Durasi (Hari)" required />
                <flux:input wire:model="airline" label="Maskapai" required />
                <flux:input wire:model="dpAmount" type="number" label="Minimal DP / Jamaah (Rp)" required />
                <flux:input wire:model="hotelMakkah" label="Hotel Makkah" required />
                <flux:input wire:model="hotelMadinah" label="Hotel Madinah" required />
                <flux:input wire:model="priceQuad" type="number" label="Harga Quad (Rp)" required />
                <flux:input wire:model="priceTriple" type="number" label="Harga Triple (Rp)" required />
                <flux:input wire:model="priceDouble" type="number" label="Harga Double (Rp)" required />
                <flux:input wire:model="agentCommissionAmount" type="number" label="Komisi Mitra / Pax (Rp)" required />
            </div>

            <flux:textarea wire:model="summary" label="Deskripsi Program" rows="3" required />

            <div class="flex justify-end gap-2">
                <flux:button type="button" variant="ghost" wire:click="$set('showPackageModal', false)">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan Paket</flux:button>
            </div>
        </form>
    </flux:modal>

    {{-- Departure Modal --}}
    <flux:modal wire:model="showDepartureModal" class="max-w-md">
        <form wire:submit="saveDeparture" class="space-y-4">
            <flux:heading size="lg">Tambah Kloter Keberangkatan</flux:heading>
            <flux:input wire:model="kloterCode" label="Kode Kloter" required />
            <flux:input wire:model="departureDate" type="date" label="Tanggal Berangkat" required />
            <flux:input wire:model="returnDate" type="date" label="Tanggal Pulang" required />
            <flux:input wire:model="embarkationCity" label="Kota Embarkasi" required />
            <flux:input wire:model="quota" type="number" label="Kuota Kursi" required />
            <div class="flex justify-end gap-2">
                <flux:button type="button" variant="ghost" wire:click="$set('showDepartureModal', false)">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan Kloter</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

