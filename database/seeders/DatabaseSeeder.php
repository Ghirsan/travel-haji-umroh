<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\CommissionStatus;
use App\Enums\DepartureStatus;
use App\Enums\PackageCategory;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Enums\RoomType;
use App\Enums\UserRole;
use App\Models\AgentProfile;
use App\Models\Booking;
use App\Models\Commission;
use App\Models\Departure;
use App\Models\GalleryItem;
use App\Models\Itinerary;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Pilgrim;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Demo Users
        $admin = User::query()->create([
            'name' => 'H. Ridwan Hakim',
            'email' => 'admin@hajiumrahtravel.id',
            'role' => UserRole::Admin,
            'phone' => '08118889001',
            'email_verified_at' => now(),
            'password' => $password,
        ]);

        $mitraAhmadUser = User::query()->create([
            'name' => 'Ust. Ahmad Fauzi',
            'email' => 'mitra@hajiumrahtravel.id',
            'role' => UserRole::Mitra,
            'phone' => '08127771001',
            'email_verified_at' => now(),
            'password' => $password,
        ]);

        $mitraAhmad = AgentProfile::query()->create([
            'user_id' => $mitraAhmadUser->id,
            'referral_code' => 'MITRA-AHMAD',
            'bank_name' => 'Bank Syariah Indonesia (BSI)',
            'bank_account_number' => '7145009812',
            'bank_account_name' => 'Ahmad Fauzi',
            'tier' => 'gold',
            'is_active' => true,
        ]);

        $mitraSitiUser = User::query()->create([
            'name' => 'Hj. Siti Aminah',
            'email' => 'siti.mitra@hajiumrahtravel.id',
            'role' => UserRole::Mitra,
            'phone' => '08136662002',
            'email_verified_at' => now(),
            'password' => $password,
        ]);

        $mitraSiti = AgentProfile::query()->create([
            'user_id' => $mitraSitiUser->id,
            'referral_code' => 'MITRA-SITI',
            'bank_name' => 'Bank Muamalat',
            'bank_account_number' => '3091124501',
            'bank_account_name' => 'Siti Aminah',
            'tier' => 'silver',
            'is_active' => true,
        ]);

        $jamaahBudi = User::query()->create([
            'name' => 'Budi Santoso',
            'email' => 'jamaah@hajiumrahtravel.id',
            'role' => UserRole::Jamaah,
            'phone' => '08129993001',
            'email_verified_at' => now(),
            'password' => $password,
        ]);

        $jamaahDewi = User::query()->create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.id',
            'role' => UserRole::Jamaah,
            'phone' => '08129993002',
            'email_verified_at' => now(),
            'password' => $password,
        ]);

        $jamaahHendra = User::query()->create([
            'name' => 'Hendra Wijaya',
            'email' => 'hendra@example.id',
            'role' => UserRole::Jamaah,
            'phone' => '08129993003',
            'email_verified_at' => now(),
            'password' => $password,
        ]);

        $jamaahNurul = User::query()->create([
            'name' => 'Nurul Hidayah',
            'email' => 'nurul@example.id',
            'role' => UserRole::Jamaah,
            'phone' => '08129993004',
            'email_verified_at' => now(),
            'password' => $password,
        ]);

        // 2. Packages (6 realistic Hajj & Umrah packages)
        $packagesData = [
            [
                'slug' => 'umroh-reguler-9-hari-nyaman',
                'title' => 'Umroh Reguler 9 Hari — Hemat & Nyaman',
                'subtitle' => 'Hotel dekat pelataran dengan bimbingan Muthawwif bersertifikat',
                'category' => PackageCategory::UmrohReguler,
                'duration_days' => 9,
                'airline' => 'Saudia Airlines (Direct CGK-MED)',
                'hotel_makkah' => 'Emaar Grand Hotel Makkah',
                'hotel_makkah_stars' => 4,
                'hotel_madinah' => 'Dallah Taibah Hotel Madinah',
                'hotel_madinah_stars' => 4,
                'price_quad' => 28500000,
                'price_triple' => 30500000,
                'price_double' => 32500000,
                'dp_amount' => 5000000,
                'agent_commission_amount' => 1500000,
                'image_path' => '/images/demo/hero-kabah.jpg',
                'summary' => 'Program Umroh Reguler 9 hari dengan penerbangan langsung tanpa transit. Cocok untuk jamaah pemula maupun keluarga yang menginginkan ibadah khusyuk dengan biaya terjangkau dan fasilitas terjamin.',
                'inclusions' => [
                    'Tiket pesawat Saudia Airlines PP (Ekonomi)',
                    'Visa Umroh & Asuransi Perjalanan Resmi',
                    'Hotel bintang 4 di Makkah & Madinah (Makan 3x sehari menu Indonesia)',
                    'Pembimbing Ibadah (Muthawwif) berpengalaman & Tour Leader',
                    'Air Zamzam 5 Liter per jamaah',
                    'Perlengkapan Umroh eksklusif (Koper, Kain Ihram/Mukena, Tas Paspor)',
                    'Manasik Umroh 2x sebelum keberangkatan',
                ],
                'exclusions' => [
                    'Pembuatan atau perpanjangan Paspor',
                    'Vaksin Meningitis & Polio (Buku Kuning)',
                    'Pengeluaran pribadi (laundry, telepon, oleh-oleh)',
                    'Kelebihan bagasi di luar ketentuan maskapai',
                ],
                'is_featured' => true,
            ],
            [
                'slug' => 'umroh-vip-syawal-bintang-5',
                'title' => 'Umroh VIP Syawal 9 Hari — Bintang 5 Pelataran',
                'subtitle' => 'Akses langsung ke Masjidil Haram & Masjid Nabawi hanya beberapa langkah',
                'category' => PackageCategory::UmrohReguler,
                'duration_days' => 9,
                'airline' => 'Garuda Indonesia (Direct CGK-JED)',
                'hotel_makkah' => 'Swissotel Al Maqam Makkah (Clock Tower)',
                'hotel_makkah_stars' => 5,
                'hotel_madinah' => 'Anwar Al Madinah Mövenpick',
                'hotel_madinah_stars' => 5,
                'price_quad' => 38900000,
                'price_triple' => 41500000,
                'price_double' => 44900000,
                'dp_amount' => 7500000,
                'agent_commission_amount' => 2000000,
                'image_path' => '/images/demo/hotel-makkah.jpg',
                'summary' => 'Nikmati kenyamanan ibadah maksimal di hotel bintang 5 tepat di pelataran Masjidil Haram dan Masjid Nabawi. Ideal bagi orang tua/lansia dan keluarga yang mengutamakan kemudahan akses shalat berjamaah 5 waktu.',
                'inclusions' => [
                    'Tiket Garuda Indonesia PP Direct Flight',
                    'Hotel Bintang 5 pelataran Masjidil Haram & Nabawi',
                    'Kereta Cepat Haramain (Madinah - Makkah)',
                    'Handling VIP Bandara & Lounge Keberangkatan',
                    'Fullboard buffet internasional & Nusantara',
                    'Perlengkapan Umroh Premium & Air Zamzam 5L',
                ],
                'exclusions' => [
                    'Paspor & Vaksin Meningitis',
                    'Upgrade kelas bisnis pesawat',
                    'Keperluan pribadi di luar paket',
                ],
                'is_featured' => true,
            ],
            [
                'slug' => 'umroh-plus-turki-12-hari',
                'title' => 'Umroh Plus Turki 12 Hari — Istanbul & Cappadocia',
                'subtitle' => 'Ibadah Umroh khusyuk dipadukan napak tilas peradaban Islam di Turki',
                'category' => PackageCategory::UmrohPlus,
                'duration_days' => 12,
                'airline' => 'Turkish Airlines',
                'hotel_makkah' => 'Pullman Zamzam Makkah',
                'hotel_makkah_stars' => 5,
                'hotel_madinah' => 'Pullman Zamzam Madinah',
                'hotel_madinah_stars' => 5,
                'price_quad' => 42500000,
                'price_triple' => 45000000,
                'price_double' => 48500000,
                'dp_amount' => 8000000,
                'agent_commission_amount' => 2500000,
                'image_path' => '/images/demo/umroh-turki.jpg',
                'summary' => 'Perpaduan perjalanan spiritual ke Tanah Suci dengan wisata sejarah kejayaan Islam di Istanbul, Bursa, dan Cappadocia. Termasuk Bosphorus Cruise dan kunjungan ke Masjid Biru serta Hagia Sophia.',
                'inclusions' => [
                    'Tiket Turkish Airlines PP + Domestik Turki',
                    'Hotel bintang 5 di Makkah, Madinah, dan Istanbul',
                    'City Tour Istanbul, Bursa, & Cappadocia + Bosphorus Cruise',
                    'Visa Umroh & Visa Turki (jika berlaku)',
                    'Guide lokal berbahasa Indonesia di Turki & Muthawwif di Saudi',
                    'Perlengkapan Umroh lengkap & Air Zamzam 5L',
                ],
                'exclusions' => [
                    'Tiket wahana Balon Udara Cappadocia (Opsional)',
                    'Paspor & Vaksin Meningitis',
                    'Tipping guide lokal Turki',
                ],
                'is_featured' => true,
            ],
            [
                'slug' => 'umroh-ramadhan-lailatul-qadr-14-hari',
                'title' => 'Umroh Ramadhan Lailatul Qadr 14 Hari',
                'subtitle' => 'Meraih keutamaan 10 malam terakhir Ramadhan di Tanah Suci',
                'category' => PackageCategory::UmrohReguler,
                'duration_days' => 14,
                'airline' => 'Emirates Airlines',
                'hotel_makkah' => 'Conrad Jabal Omar Makkah',
                'hotel_makkah_stars' => 5,
                'hotel_madinah' => 'Crowne Plaza Madinah',
                'hotel_madinah_stars' => 5,
                'price_quad' => 49500000,
                'price_triple' => 53000000,
                'price_double' => 58000000,
                'dp_amount' => 10000000,
                'agent_commission_amount' => 2500000,
                'image_path' => '/images/demo/madinah-nabawi.jpg',
                'summary' => 'Kesempatan istimewa menjalani iktikaf 10 malam terakhir Ramadhan di Masjidil Haram, lengkap dengan hidangan sahur dan buka puasa bersama serta pembimbing tahajud & tadarus.',
                'inclusions' => [
                    'Tiket Emirates Airlines PP',
                    'Hotel bintang 5 akses mudah menuju Masjid',
                    'Paket Sahur & Iftar di hotel setiap hari',
                    'Program kajian & bimbingan iktikaf Ramadhan',
                    'Perlengkapan Umroh & Air Zamzam 5L',
                ],
                'exclusions' => [
                    'Paspor & Vaksin Meningitis',
                    'Pengeluaran pribadi selama di Tanah Suci',
                ],
                'is_featured' => true,
            ],
            [
                'slug' => 'haji-khusus-onh-plus-resmi',
                'title' => 'Haji Khusus (ONH Plus) — Kuota Resmi Kemenag',
                'subtitle' => 'Masa tunggu jauh lebih singkat dengan pendampingan intensif & maktab VIP',
                'category' => PackageCategory::HajiKhusus,
                'duration_days' => 26,
                'airline' => 'Garuda Indonesia (Direct)',
                'hotel_makkah' => 'Fairmont Makkah Clock Royal Tower',
                'hotel_makkah_stars' => 5,
                'hotel_madinah' => 'The Oberoi Madinah',
                'hotel_madinah_stars' => 5,
                'price_quad' => 185000000,
                'price_triple' => 195000000,
                'price_double' => 210000000,
                'dp_amount' => 45000000,
                'agent_commission_amount' => 5000000,
                'image_path' => '/images/demo/hero-kabah.jpg',
                'summary' => 'Layanan Haji Khusus berizin resmi PIHK Kemenag RI. Fasilitas tenda ber-AC di Arafah-Mina, hotel bintang 5 di pelataran Masjid, apartemen transit Armuzna, dan tim dokter pendamping 24 jam.',
                'inclusions' => [
                    'Pendaftaran Nomor Porsi Resmi Kemenag RI (PIHK)',
                    'Tiket Garuda Indonesia PP',
                    'Hotel Bintang 5 Makkah & Madinah + Apartemen Transit Mina',
                    'Tenda VIP Maktab 111–114 ber-AC di Arafah & Mina',
                    'Bimbingan Manasik Haji intensif & Tim Dokter Indonesia',
                ],
                'exclusions' => [
                    'Dam / Qurban (dikoordinasikan tim lapangan)',
                    'Paspor & pemeriksaan kesehatan istithaah',
                ],
                'is_featured' => true,
            ],
            [
                'slug' => 'haji-furoda-langsung-berangkat',
                'title' => 'Haji Furoda — Langsung Berangkat Tanpa Antre',
                'subtitle' => 'Visa Mujamalah resmi Kerajaan Arab Saudi, berangkat di tahun yang sama',
                'category' => PackageCategory::HajiFuroda,
                'duration_days' => 25,
                'airline' => 'Saudia Airlines (Business Class Option)',
                'hotel_makkah' => 'Raffles Makkah Palace',
                'hotel_makkah_stars' => 5,
                'hotel_madinah' => 'Dar Al Taqwa Hotel Madinah',
                'hotel_madinah_stars' => 5,
                'price_quad' => 295000000,
                'price_triple' => 315000000,
                'price_double' => 340000000,
                'dp_amount' => 75000000,
                'agent_commission_amount' => 7500000,
                'image_path' => '/images/demo/madinah-nabawi.jpg',
                'summary' => 'Program Haji Mujamalah (Furoda) tanpa antre kuota reguler. Garansi 100% dana kembali apabila visa tidak terbit, didukung akomodasi paling prestisius di Makkah & Madinah.',
                'inclusions' => [
                    'Visa Haji Furoda Resmi (Terdaftar di Tasreh)',
                    'Hotel Bintang 5 VVIP menghadap Masjid',
                    'Tenda Maktab VIP Al-Muaisim / Mina Jadid ber-AC',
                    'Pendampingan Pembimbing Senior & Dokter Spesialis',
                ],
                'exclusions' => [
                    'Dam Tamattu / Qurban',
                    'Keperluan pribadi',
                ],
                'is_featured' => false,
            ],
        ];

        $packages = [];
        foreach ($packagesData as $pkgData) {
            $pkg = Package::query()->create($pkgData);
            $packages[$pkg->slug] = $pkg;
            $this->seedItineraries($pkg);
        }

        // 3. Departures / Kloter (12 upcoming departures)
        $departuresSpec = [
            ['umroh-reguler-9-hari-nyaman', 'KLT-REG-01', 35, 9, 'Jakarta (CGK)', 45, 38, DepartureStatus::Open, 21, 'Asrama Haji Pondok Gede'],
            ['umroh-reguler-9-hari-nyaman', 'KLT-REG-02', 65, 9, 'Surabaya (SUB)', 45, 42, DepartureStatus::AlmostFull, 50, 'Hotel Wyndam Surabaya'],
            ['umroh-reguler-9-hari-nyaman', 'KLT-REG-03', 95, 9, 'Jakarta (CGK)', 45, 18, DepartureStatus::Open, 80, 'Kantor Pusat Haji Umrah Travel'],
            ['umroh-vip-syawal-bintang-5', 'KLT-VIP-01', 42, 9, 'Jakarta (CGK)', 35, 35, DepartureStatus::Full, 28, 'Hotel Sultan Jakarta'],
            ['umroh-vip-syawal-bintang-5', 'KLT-VIP-02', 78, 9, 'Jakarta (CGK)', 35, 19, DepartureStatus::Open, 64, 'Hotel Sultan Jakarta'],
            ['umroh-plus-turki-12-hari', 'KLT-TRK-01', 50, 12, 'Jakarta (CGK)', 40, 36, DepartureStatus::AlmostFull, 36, 'Kantor Pusat Haji Umrah Travel'],
            ['umroh-plus-turki-12-hari', 'KLT-TRK-02', 110, 12, 'Makassar (UPG)', 36, 14, DepartureStatus::Open, 95, 'Hotel Claro Makassar'],
            ['umroh-ramadhan-lailatul-qadr-14-hari', 'KLT-RMD-01', 120, 14, 'Jakarta (CGK)', 40, 27, DepartureStatus::Open, 105, 'Masjid Agung Al-Azhar'],
            ['umroh-ramadhan-lailatul-qadr-14-hari', 'KLT-RMD-02', 150, 14, 'Surabaya (SUB)', 40, 12, DepartureStatus::Open, 135, 'Masjid Al-Akbar Surabaya'],
            ['haji-khusus-onh-plus-resmi', 'KLT-HJK-01', 180, 26, 'Jakarta (CGK)', 45, 31, DepartureStatus::Open, 150, 'Hotel Kempinski Jakarta'],
            ['haji-khusus-onh-plus-resmi', 'KLT-HJK-02', 220, 26, 'Jakarta (CGK)', 45, 9, DepartureStatus::Open, 190, 'Hotel Kempinski Jakarta'],
            ['haji-furoda-langsung-berangkat', 'KLT-HJF-01', 175, 25, 'Jakarta (CGK)', 25, 21, DepartureStatus::AlmostFull, 145, 'Hotel Fairmont Jakarta'],
        ];

        foreach ($departuresSpec as [$slug, $code, $daysAhead, $dur, $city, $quota, $taken, $status, $manasikAhead, $manasikLoc]) {
            $depDate = now()->addDays($daysAhead);
            Departure::query()->create([
                'package_id' => $packages[$slug]->id,
                'kloter_code' => $code,
                'departure_date' => $depDate->toDateString(),
                'return_date' => $depDate->addDays($dur)->toDateString(),
                'embarkation_city' => $city,
                'quota' => $quota,
                'seats_taken' => $taken,
                'status' => $status,
                'manasik_date' => now()->addDays($manasikAhead)->toDateString(),
                'manasik_location' => $manasikLoc,
            ]);
        }

        // 4. Sample Bookings, Pilgrims, Payments & Commissions
        // Booking 1: Budi Santoso (Demo Jamaah) - DP Paid + 1 Pending Installment, referred by MITRA-AHMAD
        $b1 = Booking::query()->create([
            'booking_code' => 'HUT-202612-DEMO',
            'user_id' => $jamaahBudi->id,
            'departure_id' => Departure::query()->where('kloter_code', 'KLT-REG-01')->firstOrFail()->id,
            'agent_profile_id' => $mitraAhmad->id,
            'room_type' => RoomType::Double,
            'pax_count' => 2,
            'unit_price' => 32500000,
            'total_amount' => 65000000,
            'dp_required' => 10000000,
            'paid_amount' => 10000000,
            'status' => BookingStatus::DpPaid,
            'contact_phone' => '08129993001',
            'notes' => 'Mohon kamar berdampingan untuk suami istri.',
        ]);

        Pilgrim::query()->create([
            'booking_id' => $b1->id,
            'full_name' => 'Budi Santoso',
            'nik' => '3174011508820004',
            'passport_number' => 'C4512908',
            'gender' => 'Laki-laki',
            'phone' => '08129993001',
            'document_checklist' => ['ktp' => true, 'kk' => true, 'paspor' => true, 'vaksin' => false, 'foto' => true],
        ]);
        Pilgrim::query()->create([
            'booking_id' => $b1->id,
            'full_name' => 'Siti Rahmawati',
            'nik' => '3174015204850002',
            'passport_number' => 'C4512909',
            'gender' => 'Perempuan',
            'phone' => '08129993009',
            'document_checklist' => ['ktp' => true, 'kk' => true, 'paspor' => true, 'vaksin' => false, 'foto' => false],
        ]);

        Payment::query()->create([
            'booking_id' => $b1->id,
            'amount' => 10000000,
            'payment_type' => PaymentType::Dp,
            'bank_name' => 'Bank Syariah Indonesia (BSI)',
            'sender_name' => 'Budi Santoso',
            'status' => PaymentStatus::Verified,
            'verified_by' => $admin->id,
            'verified_at' => now()->subDays(5),
        ]);

        Payment::query()->create([
            'booking_id' => $b1->id,
            'amount' => 25000000,
            'payment_type' => PaymentType::Installment,
            'bank_name' => 'Bank Syariah Indonesia (BSI)',
            'sender_name' => 'Budi Santoso',
            'status' => PaymentStatus::Pending,
            'notes' => 'Cicilan tahap kedua via mobile banking BSI.',
        ]);

        Commission::query()->create([
            'agent_profile_id' => $mitraAhmad->id,
            'booking_id' => $b1->id,
            'amount' => 3000000,
            'status' => CommissionStatus::Approved,
        ]);

        // Booking 2: Budi Santoso - Paid Full (Umroh Plus Turki)
        $b2 = Booking::query()->create([
            'booking_code' => 'HUT-202611-8821',
            'user_id' => $jamaahBudi->id,
            'departure_id' => Departure::query()->where('kloter_code', 'KLT-TRK-01')->firstOrFail()->id,
            'agent_profile_id' => null,
            'room_type' => RoomType::Quad,
            'pax_count' => 1,
            'unit_price' => 42500000,
            'total_amount' => 42500000,
            'dp_required' => 8000000,
            'paid_amount' => 42500000,
            'status' => BookingStatus::PaidFull,
            'contact_phone' => '08129993001',
        ]);

        Pilgrim::query()->create([
            'booking_id' => $b2->id,
            'full_name' => 'H. Slamet Santoso',
            'nik' => '3174010101580001',
            'passport_number' => 'B9981234',
            'gender' => 'Laki-laki',
            'phone' => '08129993001',
            'document_checklist' => ['ktp' => true, 'kk' => true, 'paspor' => true, 'vaksin' => true, 'foto' => true],
        ]);

        Payment::query()->create([
            'booking_id' => $b2->id,
            'amount' => 42500000,
            'payment_type' => PaymentType::Full,
            'bank_name' => 'Bank Muamalat',
            'sender_name' => 'Budi Santoso',
            'status' => PaymentStatus::Verified,
            'verified_by' => $admin->id,
            'verified_at' => now()->subDays(12),
        ]);

        // Booking 3: Dewi Lestari - Pending DP with Pending Payment Proof (referred by MITRA-AHMAD)
        $b3 = Booking::query()->create([
            'booking_code' => 'HUT-202612-4410',
            'user_id' => $jamaahDewi->id,
            'departure_id' => Departure::query()->where('kloter_code', 'KLT-VIP-02')->firstOrFail()->id,
            'agent_profile_id' => $mitraAhmad->id,
            'room_type' => RoomType::Triple,
            'pax_count' => 3,
            'unit_price' => 41500000,
            'total_amount' => 124500000,
            'dp_required' => 22500000,
            'paid_amount' => 0,
            'status' => BookingStatus::PendingDp,
            'contact_phone' => '08129993002',
        ]);

        foreach (['Dewi Lestari', 'Ratna Sari', 'Ahmad Zaki'] as $idx => $name) {
            Pilgrim::query()->create([
                'booking_id' => $b3->id,
                'full_name' => $name,
                'nik' => '327301100590000'.($idx + 1),
                'gender' => $idx === 2 ? 'Laki-laki' : 'Perempuan',
                'phone' => '08129993002',
                'document_checklist' => ['ktp' => true, 'kk' => true, 'paspor' => false, 'vaksin' => false, 'foto' => false],
            ]);
        }

        Payment::query()->create([
            'booking_id' => $b3->id,
            'amount' => 22500000,
            'payment_type' => PaymentType::Dp,
            'bank_name' => 'Bank Syariah Indonesia (BSI)',
            'sender_name' => 'Dewi Lestari',
            'status' => PaymentStatus::Pending,
            'notes' => 'Transfer DP 3 jamaah atas nama Dewi Lestari.',
        ]);

        // Booking 4: Hendra Wijaya - Paid Full (referred by MITRA-AHMAD, commission already Paid)
        $b4 = Booking::query()->create([
            'booking_code' => 'HUT-202610-7712',
            'user_id' => $jamaahHendra->id,
            'departure_id' => Departure::query()->where('kloter_code', 'KLT-REG-02')->firstOrFail()->id,
            'agent_profile_id' => $mitraAhmad->id,
            'room_type' => RoomType::Quad,
            'pax_count' => 2,
            'unit_price' => 28500000,
            'total_amount' => 57000000,
            'dp_required' => 10000000,
            'paid_amount' => 57000000,
            'status' => BookingStatus::PaidFull,
            'contact_phone' => '08129993003',
        ]);

        Pilgrim::query()->create([
            'booking_id' => $b4->id,
            'full_name' => 'Hendra Wijaya',
            'nik' => '3578010203800001',
            'passport_number' => 'D1122334',
            'gender' => 'Laki-laki',
            'document_checklist' => ['ktp' => true, 'kk' => true, 'paspor' => true, 'vaksin' => true, 'foto' => true],
        ]);
        Pilgrim::query()->create([
            'booking_id' => $b4->id,
            'full_name' => 'Maya Puspita',
            'nik' => '3578014203830002',
            'passport_number' => 'D1122335',
            'gender' => 'Perempuan',
            'document_checklist' => ['ktp' => true, 'kk' => true, 'paspor' => true, 'vaksin' => true, 'foto' => true],
        ]);

        Payment::query()->create([
            'booking_id' => $b4->id,
            'amount' => 57000000,
            'payment_type' => PaymentType::Full,
            'bank_name' => 'Bank Syariah Indonesia (BSI)',
            'sender_name' => 'Hendra Wijaya',
            'status' => PaymentStatus::Verified,
            'verified_by' => $admin->id,
            'verified_at' => now()->subDays(20),
        ]);

        Commission::query()->create([
            'agent_profile_id' => $mitraAhmad->id,
            'booking_id' => $b4->id,
            'amount' => 3000000,
            'status' => CommissionStatus::Paid,
            'paid_at' => now()->subDays(15),
        ]);

        // Booking 5: Nurul Hidayah - Haji Khusus DP Paid (referred by MITRA-SITI)
        $b5 = Booking::query()->create([
            'booking_code' => 'HUT-202612-9015',
            'user_id' => $jamaahNurul->id,
            'departure_id' => Departure::query()->where('kloter_code', 'KLT-HJK-01')->firstOrFail()->id,
            'agent_profile_id' => $mitraSiti->id,
            'room_type' => RoomType::Double,
            'pax_count' => 1,
            'unit_price' => 210000000,
            'total_amount' => 210000000,
            'dp_required' => 45000000,
            'paid_amount' => 45000000,
            'status' => BookingStatus::DpPaid,
            'contact_phone' => '08129993004',
        ]);

        Pilgrim::query()->create([
            'booking_id' => $b5->id,
            'full_name' => 'Hj. Nurul Hidayah',
            'nik' => '3171045506750008',
            'passport_number' => 'C7788990',
            'gender' => 'Perempuan',
            'document_checklist' => ['ktp' => true, 'kk' => true, 'paspor' => true, 'vaksin' => false, 'foto' => true],
        ]);

        Payment::query()->create([
            'booking_id' => $b5->id,
            'amount' => 45000000,
            'payment_type' => PaymentType::Dp,
            'bank_name' => 'Bank Muamalat',
            'sender_name' => 'Nurul Hidayah',
            'status' => PaymentStatus::Verified,
            'verified_by' => $admin->id,
            'verified_at' => now()->subDays(3),
        ]);

        Commission::query()->create([
            'agent_profile_id' => $mitraSiti->id,
            'booking_id' => $b5->id,
            'amount' => 5000000,
            'status' => CommissionStatus::Approved,
        ]);

        // 5. Testimonials (6 published)
        $testimonials = [
            [
                'jamaah_name' => 'H. Irfan Kurniawan & Keluarga',
                'city' => 'Jakarta Selatan',
                'package_name' => 'Umroh VIP Syawal 9 Hari',
                'rating' => 5,
                'quote' => 'Alhamdulillah, pelayanan Haji Umrah Travel sangat amanah. Hotel benar-benar di pelataran Masjidil Haram sehingga orang tua kami yang sudah sepuh bisa shalat berjamaah tanpa kesulitan.',
                'departure_label' => 'Keberangkatan Syawal 2026',
            ],
            [
                'jamaah_name' => 'dr. Anisa Putri',
                'city' => 'Bandung',
                'package_name' => 'Umroh Plus Turki 12 Hari',
                'rating' => 5,
                'quote' => 'Muthawwif dan tour leader-nya sangat sabar membimbing manasik maupun selama thawaf. Perjalanan di Istanbul juga rapi dan makanannya selalu sesuai selera Nusantara.',
                'departure_label' => 'Keberangkatan Maret 2026',
            ],
            [
                'jamaah_name' => 'Bpk. Gunawan Prasetyo',
                'city' => 'Surabaya',
                'package_name' => 'Umroh Reguler 9 Hari',
                'rating' => 5,
                'quote' => 'Transparansi biaya dari awal sampai pulang tidak ada biaya tersembunyi. Tracking berkas dan jadwal manasik di portal jamaah sangat membantu kami mempersiapkan semuanya.',
                'departure_label' => 'Keberangkatan Februari 2026',
            ],
            [
                'jamaah_name' => 'Ibu Rahmawati Malik',
                'city' => 'Makassar',
                'package_name' => 'Umroh Ramadhan Lailatul Qadr',
                'rating' => 5,
                'quote' => 'Pengalaman iktikaf 10 malam terakhir yang tak terlupakan. Semua jamaah terlayani dengan baik, kajian rutin setiap hari membuat ibadah terasa lebih bermakna.',
                'departure_label' => 'Keberangkatan Ramadhan 2026',
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::query()->create($t);
        }

        // 6. Gallery Items (4 editorial photos)
        $gallery = [
            [
                'title' => 'Suasana Thawaf di Masjidil Haram',
                'category' => 'Makkah Al-Mukarramah',
                'image_path' => '/images/demo/hero-kabah.jpg',
                'caption' => 'Momen khusyuk jamaah melaksanakan thawaf di pelataran Ka\'bah saat senja.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Ketenangan Pagi di Masjid Nabawi',
                'category' => 'Madinah Al-Munawwarah',
                'image_path' => '/images/demo/madinah-nabawi.jpg',
                'caption' => 'Payung pelataran Masjid Nabawi terbuka menyambut jamaah shalat Subuh.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Akomodasi Bintang 5 Dekat Pelataran',
                'category' => 'Akomodasi',
                'image_path' => '/images/demo/hotel-makkah.jpg',
                'caption' => 'Kamar suite nyaman dengan pemandangan langsung menuju Menara Jam Haram.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Napak Tilas Sejarah Islam di Istanbul',
                'category' => 'Umroh Plus',
                'image_path' => '/images/demo/umroh-turki.jpg',
                'caption' => 'Kunjungan Masjid Biru (Sultan Ahmed) bersama rombongan Umroh Plus Turki.',
                'sort_order' => 4,
            ],
        ];

        foreach ($gallery as $g) {
            GalleryItem::query()->create($g);
        }
    }

    private function seedItineraries(Package $package): void
    {
        $days = match ($package->category) {
            PackageCategory::UmrohPlus => [
                [1, 'Keberangkatan Jakarta — Istanbul', 'Berkumpul di Terminal 3 Soekarno-Hatta, proses check-in dan penerbangan menuju Istanbul.', 'Jakarta / Istanbul'],
                [2, 'City Tour Istanbul — Masjid Biru & Hagia Sophia', 'Ziarah Masjid Sultan Ahmed, Hagia Sophia, Topkapi Palace, dan menikmati Bosphorus Cruise.', 'Istanbul'],
                [3, 'Bursa & Perjalanan Menuju Madinah', 'Mengunjungi Masjid Agung Bursa kemudian penerbangan malam menuju Bandara Madinah.', 'Bursa / Madinah'],
                [4, 'Ziarah Raudhah & Masjid Nabawi', 'Memperbanyak ibadah di Masjid Nabawi dan ziarah Raudhah sesuai jadwal Tasreh.', 'Madinah'],
                [5, 'City Tour Madinah (Jabal Uhud & Masjid Quba)', 'Mengunjungi Masjid Quba, Kebun Kurma, dan Jabal Uhud bersama Muthawwif.', 'Madinah'],
                [6, 'Miqat Bir Ali — Pelaksanaan Umroh Pertama', 'Check-out Madinah, mengambil miqat di Masjid Dzulhulaifah, tiba di Makkah dan melaksanakan Umroh.', 'Makkah'],
                [7, 'Ibadah Mandiri & Memperbanyak Thawaf', 'Fokus ibadah shalat fardhu berjamaah dan thawaf sunnah di Masjidil Haram.', 'Makkah'],
                [8, 'City Tour Makkah & Umroh Kedua', 'Ziarah Jabal Tsur, Padang Arafah, Jabal Rahmah, Mina, dan miqat di Ji\'ranah.', 'Makkah'],
                [12, 'Thawaf Wada & Kepulangan ke Tanah Air', 'Melaksanakan Thawaf Wada dan bertolak ke Bandara Jeddah untuk kepulangan ke Indonesia.', 'Jeddah / Jakarta'],
            ],
            PackageCategory::HajiKhusus, PackageCategory::HajiFuroda => [
                [1, 'Keberangkatan Menuju Madinah', 'Pelepasan jamaah dari Lounge VIP Bandara Soekarno-Hatta menuju Madinah Al-Munawwarah.', 'Jakarta / Madinah'],
                [4, 'Ibadah Arba\'in & Ziarah Madinah', 'Memaksimalkan ibadah di Masjid Nabawi, ziarah Raudhah, Masjid Quba, dan Jabal Uhud.', 'Madinah'],
                [9, 'Menuju Makkah & Umroh Qudum', 'Mengambil miqat di Bir Ali, tiba di hotel pelataran Makkah dan melaksanakan Umroh.', 'Makkah'],
                [14, 'Puncak Haji: Tarwiyah, Arafah, Muzdalifah & Mina', 'Menempati tenda VIP ber-AC selama wukuf di Arafah, mabit di Muzdalifah, dan melontar jumrah di Mina.', 'Armuzna'],
                [19, 'Thawaf Ifadhah & Tahallul Tsani', 'Menyempurnakan rukun Haji dengan Thawaf Ifadhah dan Sa\'i di Masjidil Haram.', 'Makkah'],
                [25, 'Thawaf Wada & Kembali ke Indonesia', 'Menunaikan Thawaf Wada serta penerimaan Air Zamzam 5L saat tiba di Tanah Air.', 'Jeddah / Jakarta'],
            ],
            default => [
                [1, 'Keberangkatan Menuju Tanah Suci', 'Berkumpul di bandara 4 jam sebelum keberangkatan, pembagian paspor & boarding pass, terbang ke Madinah.', 'Jakarta / Madinah'],
                [2, 'Tiba di Madinah & Shalat di Masjid Nabawi', 'Check-in hotel Madinah, istirahat sejenak, dilanjutkan shalat berjamaah di Masjid Nabawi.', 'Madinah'],
                [3, 'Ziarah Raudhah & Kota Madinah', 'Ziarah Makam Rasulullah SAW, Raudhah, Masjid Quba, Masjid Qiblatain, dan Jabal Uhud.', 'Madinah'],
                [4, 'Miqat Bir Ali — Menuju Makkah & Umroh Pertama', 'Berpakaian ihram, mengambil miqat di Bir Ali, tiba di Makkah dan menunaikan rukun Umroh.', 'Makkah'],
                [5, 'Memperbanyak Ibadah di Masjidil Haram', 'Fokus shalat 5 waktu, qiyamul lail, dan thawaf sunnah di pelataran Ka\'bah.', 'Makkah'],
                [6, 'City Tour Makkah (Jabal Rahmah & Miqat Ji\'ranah)', 'Mengunjungi Jabal Tsur, Arafah, Muzdalifah, Mina, dan mengambil miqat untuk Umroh sunnah.', 'Makkah'],
                [7, 'Ibadah Mandiri & Tausiyah Pemantapan Hati', 'Sesi kajian bersama pembimbing dan muhasabah persiapan pulang ke Tanah Air.', 'Makkah'],
                [8, 'Thawaf Wada & Bertolak ke Jeddah', 'Melaksanakan Thawaf Wada sebelum bertolak menuju Bandara King Abdulaziz Jeddah.', 'Jeddah'],
                [9, 'Tiba Kembali di Tanah Air', 'InsyaAllah tiba di Bandara Soekarno-Hatta dengan predikat Umroh Maqbulah.', 'Jakarta'],
            ],
        };

        foreach ($days as [$dayNum, $title, $desc, $loc]) {
            Itinerary::query()->create([
                'package_id' => $package->id,
                'day_number' => $dayNum,
                'title' => $title,
                'description' => $desc,
                'location' => $loc,
            ]);
        }
    }
}
