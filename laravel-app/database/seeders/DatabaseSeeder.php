<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\City;
use App\Models\District;
use App\Models\Favorite;
use App\Models\PaymentMethod;
use App\Models\Promo;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceHistory;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Workshop;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Service Categories
        $categories = [
            ['name' => 'Servis Mobil', 'icon' => '🚗', 'description' => 'Servis rutin dan perawatan mobil'],
            ['name' => 'Servis Motor', 'icon' => '🏍️', 'description' => 'Servis rutin dan perawatan motor'],
            ['name' => 'Ganti Ban', 'icon' => '🛞', 'description' => 'Penggantian ban mobil dan motor'],
            ['name' => 'Body Repair', 'icon' => '🎨', 'description' => 'Perbaikan body dan cat kendaraan'],
            ['name' => 'Aki & Listrik', 'icon' => '🔋', 'description' => 'Servis aki dan kelistrikan kendaraan'],
            ['name' => 'Spare Part', 'icon' => '🧰', 'description' => 'Penjualan dan pemasangan spare part'],
        ];
        $catModels = collect();
        foreach ($categories as $cat) {
            $catModels[] = ServiceCategory::create($cat);
        }

        // 2. Cities
        $cityNames = ['Malang', 'Surabaya', 'Jakarta', 'Bandung', 'Yogyakarta', 'Semarang', 'Medan', 'Makassar'];
        $cities = collect();
        foreach ($cityNames as $name) {
            $cities[] = City::create(['name' => $name]);
        }

        // 3. Districts per city
        $districtMap = [
            0 => ['Dau', 'Lowokwaru', 'Klojen', 'Sukun', 'Blimbing'],
            1 => ['Wonokromo', 'Gubeng', 'Tegalsari'],
            2 => ['Menteng', 'Kemayoran'],
        ];
        $districtsByCity = [];
        foreach ($districtMap as $cityIdx => $names) {
            $districtsByCity[$cityIdx] = [];
            foreach ($names as $dName) {
                $districtsByCity[$cityIdx][] = District::create(['city_id' => $cities[$cityIdx]->id, 'name' => $dName]);
            }
        }

        // 4. Admin
        $admin = User::create([
            'name' => 'Admin OtoGap',
            'email' => 'admin@otogap.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // 5. Payment Methods
        $paymentMethods = collect([
            PaymentMethod::create(['name' => 'Cash', 'icon' => '💵']),
            PaymentMethod::create(['name' => 'Transfer Bank', 'icon' => '🏦']),
            PaymentMethod::create(['name' => 'E-Wallet', 'icon' => '📱']),
        ]);

        // 6. 10 Bengkel users + workshops
        $bengkelUsers = collect();
        $workshopNames = [
            'AHASS Sengkaling', 'Auto Jaya Motor', 'Berkah Motor', 'Garda Speed Garage',
            'Anwar Jaya Mobil', 'Rapid Wheel Service', 'Sinar Jaya Bengkel', 'Prima Motor',
            'Mitra Teknik', 'Abadi Jaya Otomotif'
        ];
        $descriptions = [
            'Spesialis servis motor matic & manual dengan teknisi tersertifikasi.',
            'Bengkel mobil umum dengan layanan tune-up dan ganti oli.',
            'Layanan servis rutin dan kelistrikan motor, proses cepat.',
            'Spesialis kaki-kaki dan body repair mobil dengan garansi.',
            'Bengkel keluarga dengan layanan servis berkala dan pengecekan gratis.',
            'Layanan spooring, balancing, dan ganti ban untuk mobil dan motor.',
            'Bengkel umum dengan teknisi berpengalaman lebih dari 10 tahun.',
            'Spesialis mesin mobil dengan peralatan modern.',
            'Servis AC kendaraan dan perawatan berkala.',
            'Perbaikan mesin dan transmisi untuk semua jenis kendaraan.',
        ];
        $services = [
            'Ganti Oli Mesin', 'Tune Up Engine', 'Servis Rem', 'Servis AC',
            'Ganti Ban', 'Spooring & Balancing', 'Body Repair', 'Cat Kendaraan',
            'Ganti Aki', 'Servis Injeksi', 'Overhaul Mesin', 'Ganti Kampas Rem',
        ];
        $servicePrices = [75000, 150000, 85000, 200000, 120000, 100000, 500000, 350000, 250000, 180000, 1500000, 95000];

        $workshopCoords = [
            // city index 0 = Malang, 1 = Surabaya, 2 = Jakarta
            0 => [-7.9196, 112.5875], // AHASS Sengkaling (Malang - Dau)
            1 => [-7.2819, 112.7383], // Auto Jaya Motor (Surabaya - Wonokromo)
            2 => [-6.1944, 106.8350], // Berkah Motor (Jakarta - Menteng)
            3 => [-7.9467, 112.6156], // Garda Speed Garage (Malang - Lowokwaru)
            4 => [-7.2658, 112.7521], // Anwar Jaya Mobil (Surabaya - Gubeng)
            5 => [-6.1652, 106.8477], // Rapid Wheel Service (Jakarta - Kemayoran)
            6 => [-7.9772, 112.6338], // Sinar Jaya Bengkel (Malang - Klojen)
            7 => [-7.2612, 112.7376], // Prima Motor (Surabaya - Tegalsari)
            8 => [-6.1889, 106.8295], // Mitra Teknik (Jakarta - Menteng)
            9 => [-7.9912, 112.6194], // Abadi Jaya Otomotif (Malang - Sukun)
        ];

        for ($i = 0; $i < 10; $i++) {
            $bengkelUser = User::create([
                'name' => 'Pemilik ' . $workshopNames[$i],
                'email' => "bengkel{$i}@otogap.com",
                'password' => 'password',
                'role' => 'bengkel',
            ]);
            $bengkelUsers[] = $bengkelUser;

            $cityIdx = $i % 3;
            $cityDistricts = $districtsByCity[$cityIdx];
            $district = $cityDistricts[intdiv($i, 3) % count($cityDistricts)];
            $coords = $workshopCoords[$i];
            $workshop = Workshop::create([
                'user_id' => $bengkelUser->id,
                'name' => $workshopNames[$i],
                'slug' => \Illuminate\Support\Str::slug($workshopNames[$i]),
                'description' => $descriptions[$i],
                'address' => 'Jl. Merdeka No. ' . ($i + 10),
                'city_id' => $cities[$cityIdx]->id,
                'district_id' => $district->id,
                'phone' => '08123456789' . $i,
                'email' => $bengkelUser->email,
                'latitude' => $coords[0],
                'longitude' => $coords[1],
                'is_verified' => $i < 7,
                'opening_hours' => [
                    'senin' => '08:00 - 17:00',
                    'selasa' => '08:00 - 17:00',
                    'rabu' => '08:00 - 17:00',
                    'kamis' => '08:00 - 17:00',
                    'jumat' => '08:00 - 17:00',
                    'sabtu' => '08:00 - 15:00',
                    'minggu' => 'Tutup',
                ],
            ]);

            // Create 3-5 services per workshop
            $numServices = rand(3, 5);
            $shuffledServices = collect($services)->shuffle()->take($numServices);
            foreach ($shuffledServices as $sIdx => $sName) {
                Service::create([
                    'workshop_id' => $workshop->id,
                    'service_category_id' => $catModels[($i + $sIdx) % count($catModels)]->id,
                    'name' => $sName,
                    'description' => 'Layanan ' . strtolower($sName) . ' berkualitas.',
                    'price' => $servicePrices[array_search($sName, $services)] ?? rand(50000, 300000),
                    'vehicle_type' => ['mobil', 'motor', 'semua'][rand(0, 2)],
                ]);
            }
        }

        // 7. 20 Customers + vehicles
        $customerUsers = collect();
        $customerNames = [
            'Budi Santoso', 'Dewi Lestari', 'Ahmad Rizki', 'Siti Nurhaliza', 'Rudi Hermawan',
            'Anisa Putri', 'Hendra Wijaya', 'Maya Sari', 'Joko Prasetyo', 'Rina Wulandari',
            'Andi Cahyono', 'Linda Agustina', 'Dimas Pratama', 'Ratna Dewi', 'Fajar Nugroho',
            'Yuni Astuti', 'Bayu Firmansyah', 'Dian Permata', 'Gilang Ramadhan', 'Nisa Aulia'
        ];
        $vehicles = [
            ['Toyota Avanza', 'Toyota', 'Avanza', 2020], ['Honda Vario', 'Honda', 'Vario', 2022],
            ['Suzuki Ertiga', 'Suzuki', 'Ertiga', 2021], ['Honda Beat', 'Honda', 'Beat', 2023],
            ['Toyota Innova', 'Toyota', 'Innova', 2019], ['Yamaha NMAX', 'Yamaha', 'NMAX', 2022],
            ['Daihatsu Xenia', 'Daihatsu', 'Xenia', 2020], ['Honda PCX', 'Honda', 'PCX', 2023],
            ['Mitsubishi Xpander', 'Mitsubishi', 'Xpander', 2021], ['Honda CBR', 'Honda', 'CBR', 2022],
        ];
        $plateLetters = ['N', 'AB', 'DK', 'B', 'L'];
        $plateColors = ['Putih', 'Hitam', 'Silver', 'Merah', 'Biru'];

        for ($i = 0; $i < 20; $i++) {
            $cust = User::create([
                'name' => $customerNames[$i],
                'email' => "customer{$i}@otogap.com",
                'password' => 'password',
                'role' => 'customer',
                'phone' => '08198765432' . str_pad($i, 2, '0', STR_PAD_LEFT),
            ]);
            $customerUsers[] = $cust;

            // Assign 1-2 vehicles per customer
            $vData = $vehicles[$i % count($vehicles)];
            Vehicle::create([
                'user_id' => $cust->id,
                'name' => $vData[1] . ' ' . $vData[2],
                'brand' => $vData[1],
                'type' => $vData[2],
                'year' => $vData[3],
                'license_plate' => $plateLetters[$i % 5] . ' ' . rand(1000, 9999) . ' ' . chr(65 + rand(0, 25)) . chr(65 + rand(0, 25)),
                'color' => $plateColors[$i % 5],
            ]);
        }

        // 8. 50 Bookings
        $workshops = Workshop::all();
        $statusList = ['pending', 'confirmed', 'on_process', 'completed', 'completed', 'completed'];
        $allServices = Service::all();
        $reviews = [
            'Sangat puas! Teknisi ramah dan hasilnya memuaskan.',
            'Pelayanan cepat, harga terjangkau. Recommended banget!',
            'Tempatnya bersih dan rapi. Servis AC jadi dingin lagi.',
            'Kampas rem diganti dengan yang baru, rem jadi pakem.',
            'Ganti oli mesin selesai dalam 30 menit. Mantap!',
            'Body repair hasilnya sempurna seperti baru.',
            'Tune up mobil jadi irit bbm lagi. Terima kasih!',
            'Spooring dan balancing dilakukan dengan teliti.',
            'Harga transparan, tidak ada biaya tambahan yang aneh.',
            'Bengkel terpercaya, sudah kesini ketiga kalinya.',
        ];

        $allBookings = collect();
        for ($i = 0; $i < 50; $i++) {
            $workshop = $workshops->random();
            $customer = $customerUsers->random();
            $status = $statusList[array_rand($statusList)];
            $wkServices = $workshop->services()->get()->random(min(3, $workshop->services()->count()));
            $total = $wkServices->sum('price');

            $booking = Booking::create([
                'user_id' => $customer->id,
                'workshop_id' => $workshop->id,
                'vehicle_id' => Vehicle::where('user_id', $customer->id)->first()?->id,
                'booking_date' => now()->subDays(rand(0, 30)),
                'booking_time' => sprintf('%02d:00', rand(8, 16)),
                'notes' => rand(0, 1) ? 'Mohon dicek semuanya' : null,
                'status' => $status,
                'total_price' => $total,
            ]);

            foreach ($wkServices as $svc) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'service_id' => $svc->id,
                    'price' => $svc->price,
                ]);
            }

            Transaction::create([
                'booking_id' => $booking->id,
                'payment_method_id' => $paymentMethods[$i % $paymentMethods->count()]->id,
                'amount' => $total,
                'status' => $status === 'completed' ? 'paid' : 'pending',
                'paid_at' => $status === 'completed' ? now() : null,
            ]);

            if ($status === 'completed') {
                ServiceHistory::create([
                    'user_id' => $customer->id,
                    'workshop_id' => $workshop->id,
                    'vehicle_id' => $booking->vehicle_id,
                    'booking_id' => $booking->id,
                    'service_name' => $wkServices->pluck('name')->implode(', '),
                    'description' => $booking->notes,
                    'cost' => $total,
                    'service_date' => $booking->booking_date,
                    'next_service_date' => $booking->booking_date->copy()->addMonths(3),
                ]);
            }

            $allBookings[] = $booking;
        }

        // 9. 100 Reviews
        $completedBookings = $allBookings->filter(fn($b) => $b->status === 'completed');
        $reviewCount = 0;
        foreach ($completedBookings as $booking) {
            if ($reviewCount >= 100) break;
            Review::create([
                'user_id' => $booking->user_id,
                'workshop_id' => $booking->workshop_id,
                'booking_id' => $booking->id,
                'rating' => rand(3, 5),
                'comment' => $reviews[array_rand($reviews)],
            ]);
            $reviewCount++;
        }

        // Add extra reviews to reach ~100
        while ($reviewCount < 100) {
            $workshop = $workshops->random();
            $customer = $customerUsers->random();
            Review::create([
                'user_id' => $customer->id,
                'workshop_id' => $workshop->id,
                'booking_id' => null,
                'rating' => rand(3, 5),
                'comment' => $reviews[array_rand($reviews)],
            ]);
            $reviewCount++;
        }

        // 10. Favorites (avoid duplicates)
        $favPairs = [];
        $attempts = 0;
        while (count($favPairs) < 20 && $attempts < 100) {
            $userId = $customerUsers->random()->id;
            $workshopId = $workshops->random()->id;
            $pairKey = $userId . '-' . $workshopId;
            if (!in_array($pairKey, $favPairs)) {
                $favPairs[] = $pairKey;
                Favorite::create(['user_id' => $userId, 'workshop_id' => $workshopId]);
            }
            $attempts++;
        }

        // 11. Default Promos
        $defaultPromos = [
            [
                'code' => 'HEMAT20',
                'title' => 'Diskon 20% Servis Berkala (maks. Rp100.000)',
                'discount_type' => 'percent',
                'discount_value' => 20,
                'max_discount' => 100000,
                'min_subtotal' => 0,
                'first_booking_only' => false,
                'is_active' => true,
            ],
            [
                'code' => 'SERVIS10',
                'title' => 'Diskon 10% Semua Layanan (maks. Rp50.000)',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'max_discount' => 50000,
                'min_subtotal' => 0,
                'first_booking_only' => false,
                'is_active' => true,
            ],
            [
                'code' => 'OTOGAP50',
                'title' => 'Potongan Rp50.000 Pengguna Baru (min. Rp100.000)',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'max_discount' => null,
                'min_subtotal' => 100000,
                'first_booking_only' => true,
                'is_active' => true,
            ],
        ];
        foreach ($defaultPromos as $promoData) {
            Promo::firstOrCreate(['code' => $promoData['code']], $promoData);
        }

        // 12. Starter In-App Notifications
        AppNotification::notify(
            (int) $admin->id,
            'Sistem Monitoring & Notifikasi Aktif',
            'Platform OtoGap siap memantau booking masuk, pesan kontak, dan bot aktivitas langsung.',
            '/admin/bookings',
            'info'
        );
        if ($bengkelUsers->isNotEmpty()) {
            AppNotification::notify(
                (int) $bengkelUsers->first()->id,
                'Antrean Bengkel Siap Menerima Booking',
                'Pelanggan kini dapat melihat jadwal slot dan mengunggah bukti pembayaran langsung dari invoice.',
                '/workshop/bookings',
                'booking'
            );
        }
        if ($customerUsers->isNotEmpty()) {
            AppNotification::notify(
                (int) $customerUsers->first()->id,
                'Selamat Datang di OtoGap!',
                'Gunakan kode promo HEMAT20 saat booking servis pertama untuk diskon 20%.',
                '/promo',
                'info'
            );
        }
    }
}