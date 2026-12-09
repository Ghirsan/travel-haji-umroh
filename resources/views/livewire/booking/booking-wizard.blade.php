@use('App\Support\Money')

<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    {{-- Progress Steps Header --}}
    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-widest text-amber-700">Pendaftaran Online</p>
        <h1 class="mt-1 font-display text-2xl font-bold text-emerald-950 sm:text-3xl">
            {{ $departure->package->title }}
        </h1>
        <p class="mt-1 text-sm text-zinc-600">
            Kloter <strong>{{ $departure->kloter_code }}</strong> • Keberangkatan {{ $departure->departure_date->translatedFormat('d M Y') }} ({{ $departure->embarkation_city }})
        </p>

        <div class="mt-6 grid grid-cols-3 gap-2">
            @foreach ([1 => '1. Kamar & Jumlah', 2 => '2. Data Jamaah', 3 => '3. Pembayaran'] as $num => $label)
                <div class="rounded-xl border px-3 py-2.5 text-center text-xs font-semibold transition {{ $step === $num ? 'border-emerald-800 bg-emerald-900 text-white' : ($step > $num ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-zinc-200 bg-white text-zinc-400') }}">
                    {{ $label }}
                </div>
            @endforeach
        </div>
    </div>

    @if (! $departure->isBookable() && $step < 3)
        <flux:callout variant="warning" icon="exclamation-triangle">
            <flux:callout.heading>Kloter Penuh</flux:callout.heading>
            <flux:callout.text>Maaf, kuota kursi untuk kloter ini sudah terpenuhi. Silakan pilih jadwal keberangkatan lainnya.</flux:callout.text>
        </flux:callout>
        <div class="mt-4">
            <flux:button href="{{ route('packages.show', $departure->package) }}">Kembali ke Detail Paket</flux:button>
        </div>
    @else
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-8">
                {{-- STEP 1 --}}
                @if ($step === 1)
                    <div class="space-y-6 rounded-2xl border border-zinc-200 bg-white p-6 shadow-xs">
                        <div>
                            <h2 class="font-display text-xl font-bold text-zinc-900">Pilih Tipe Kamar &amp; Jumlah Jamaah</h2>
                            <p class="mt-1 text-xs text-zinc-500">Sisa kursi tersedia pada kloter ini: <strong>{{ $departure->remainingSeats() }} seat</strong>.</p>
                        </div>

                        <div class="space-y-3">
                            @foreach ($roomTypes as $room)
                                <label
                                    wire:click="$set('roomType', '{{ $room->value }}')"
                                    class="flex cursor-pointer items-center justify-between rounded-xl border p-4 transition {{ $roomType === $room->value ? 'border-emerald-800 bg-emerald-50/70 ring-1 ring-emerald-800' : 'border-zinc-200 hover:bg-zinc-50' }}"
                                >
                                    <div>
                                        <p class="text-sm font-semibold text-zinc-900">{{ $room->label() }}</p>
                                        <p class="text-xs text-zinc-500">Termasuk makan 3x sehari &amp; hotel sesuai paket</p>
                                    </div>
                                    <span class="text-base font-bold text-emerald-900">
                                        {{ Money::rupiah($departure->package->priceForRoom($room)) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-zinc-200 bg-zinc-50 p-4">
                            <div>
                                <p class="text-sm font-semibold text-zinc-900">Jumlah Jamaah (Pax)</p>
                                <p class="text-xs text-zinc-500">Maksimal 10 jamaah per kode booking</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" wire:click="decrementPax" class="flex size-9 items-center justify-center rounded-lg border border-zinc-300 bg-white font-bold hover:bg-zinc-100">-</button>
                                <span class="w-8 text-center text-base font-bold">{{ $paxCount }}</span>
                                <button type="button" wire:click="incrementPax" class="flex size-9 items-center justify-center rounded-lg border border-zinc-300 bg-white font-bold hover:bg-zinc-100">+</button>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <flux:button variant="primary" wire:click="nextStep">
                                Lanjut Isi Data Jamaah &rarr;
                            </flux:button>
                        </div>
                    </div>
                @endif

                {{-- STEP 2 --}}
                @if ($step === 2)
                    <form wire:submit="submitBooking" class="space-y-6 rounded-2xl border border-zinc-200 bg-white p-6 shadow-xs">
                        <div>
                            <h2 class="font-display text-xl font-bold text-zinc-900">Data Pendaftar &amp; Jamaah</h2>
                            <p class="mt-1 text-xs text-zinc-500">Lengkapi identitas sesuai KTP/Paspor untuk pengurusan manifest &amp; visa.</p>
                        </div>

                        @guest
                            <div class="grid gap-4 rounded-xl border border-emerald-200 bg-emerald-50/50 p-4 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-900">Akun Portal Jamaah</p>
                                    <p class="text-xs text-zinc-600">Akun ini digunakan untuk memantau pembayaran &amp; unggah dokumen.</p>
                                </div>
                                <flux:input wire:model="accountName" label="Nama Penanggung Jawab" required />
                                <flux:input wire:model="accountEmail" type="email" label="Email Aktif" required />
                            </div>
                        @endguest

                        <div class="grid gap-4 sm:grid-cols-2">
                            <flux:input wire:model="contactPhone" label="Nomor WhatsApp Aktif" placeholder="0812xxxxxxxx" required />
                            <flux:input wire:model="referralCode" label="Kode Referral Mitra (Opsional)" placeholder="Contoh: MITRA-AHMAD" />
                        </div>

                        <div class="space-y-4">
                            @foreach ($pilgrims as $index => $pilgrim)
                                <div wire:key="pilgrim-{{ $index }}" class="rounded-xl border border-zinc-200 p-4">
                                    <p class="mb-3 text-sm font-bold text-emerald-900">Jamaah #{{ $index + 1 }}</p>
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <flux:input wire:model="pilgrims.{{ $index }}.full_name" label="Nama Lengkap (Sesuai KTP)" required />
                                        <flux:input wire:model="pilgrims.{{ $index }}.nik" label="NIK (16 Digit)" required />
                                        <flux:select wire:model="pilgrims.{{ $index }}.gender" label="Jenis Kelamin">
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </flux:select>
                                        <flux:input wire:model="pilgrims.{{ $index }}.passport_number" label="Nomor Paspor (Jika sudah ada)" placeholder="Opsional" />
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <flux:textarea wire:model="notes" label="Catatan Tambahan (Opsional)" placeholder="Misal: permintaan kamar berdampingan, kursi roda, dll." rows="2" />

                        <div class="flex items-center justify-between pt-2">
                            <flux:button type="button" variant="ghost" wire:click="previousStep">&larr; Kembali</flux:button>
                            <flux:button type="submit" variant="primary">Konfirmasi Pendaftaran</flux:button>
                        </div>
                    </form>
                @endif

                {{-- STEP 3 --}}
                @if ($step === 3 && $createdBooking)
                    <div class="space-y-6 rounded-2xl border border-emerald-200 bg-white p-6 shadow-xs">
                        <div class="rounded-xl bg-emerald-50 p-5 text-center">
                            <p class="text-xs font-semibold uppercase tracking-widest text-emerald-700">Pendaftaran Berhasil</p>
                            <h2 class="mt-1 font-display text-2xl font-bold text-emerald-950">Kode Booking: {{ $createdBooking->booking_code }}</h2>
                            <p class="mt-1 text-sm text-zinc-600">
                                Silakan lakukan transfer Uang Muka (DP) ke rekening resmi di bawah ini, lalu unggah bukti transfer di Portal Jamaah.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach (config('travel.bank_accounts') as $bank)
                                <div class="rounded-xl border border-zinc-200 p-4">
                                    <p class="text-xs font-semibold text-emerald-800">{{ $bank['bank_name'] }}</p>
                                    <p class="mt-1 font-mono text-lg font-bold text-zinc-900">{{ $bank['account_number'] }}</p>
                                    <p class="text-xs text-zinc-500">a.n. {{ $bank['account_name'] }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap justify-between gap-3 pt-2">
                            <flux:button variant="outline" href="{{ route('booking.track', ['code' => $createdBooking->booking_code]) }}">
                                Cek Status Booking
                            </flux:button>
                            <flux:button variant="primary" href="{{ route('jamaah.dashboard') }}">
                                Masuk Portal Jamaah &amp; Upload Bukti Bayar &rarr;
                            </flux:button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Summary Sidebar --}}
            <div class="lg:col-span-4">
                <div class="sticky top-24 rounded-2xl border border-zinc-200 bg-white p-6 shadow-xs">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Ringkasan Biaya</p>
                    <h3 class="mt-1 font-display text-lg font-bold text-zinc-900">{{ $departure->package->title }}</h3>
                    <div class="mt-4 space-y-2 border-t border-zinc-100 pt-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Tipe Kamar</span>
                            <span class="font-medium">{{ $roomEnum->shortLabel() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Harga / Jamaah</span>
                            <span class="font-medium">{{ Money::rupiah($unitPrice) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Jumlah Jamaah</span>
                            <span class="font-medium">{{ $paxCount }} orang</span>
                        </div>
                        <div class="flex justify-between border-t border-zinc-100 pt-2 text-base font-bold text-emerald-950">
                            <span>Total Biaya</span>
                            <span>{{ Money::rupiah($totalAmount) }}</span>
                        </div>
                        <div class="flex justify-between text-amber-700">
                            <span class="font-medium">Minimal DP Sekarang</span>
                            <span class="font-bold">{{ Money::rupiah($dpRequired) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

