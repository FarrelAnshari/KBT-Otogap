<?php

namespace App\Services;

use App\Models\AdminAuditLog;
use App\Models\AppNotification;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\ServiceHistory;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Workshop;
use App\Support\InspectionReport;
use Illuminate\Support\Facades\DB;

class DemoActivityBotService
{
    public static function chooseWaveSize(?int $forced = null): int
    {
        if ($forced !== null) {
            return max(1, min(5, $forced));
        }

        $roll = random_int(1, 100);
        if ($roll <= 30) {
            return 1;
        }
        if ($roll <= 75) {
            return 2;
        }

        return 3;
    }

    /**
     * Simulate realistic multi-role activity (customers, workshops, admin) in random waves.
     *
     * @return array{wave_size: int, events: array<int, array{role: string, title: string, summary: string}>}
     */
    public function tick(?User $viewer = null, ?int $forcedCount = null): array
    {
        $waveSize = self::chooseWaveSize($forcedCount);
        $events = [];

        for ($i = 0; $i < $waveSize; $i++) {
            $action = $this->pickRoleAction($viewer);
            $event = match ($action) {
                'customer_booking' => $this->runCustomerBookingBot($viewer),
                'customer_review' => $this->runCustomerReviewBot($viewer),
                'workshop_progress' => $this->runWorkshopProgressBot($viewer),
                'workshop_reply' => $this->runWorkshopReplyBot(),
                'admin_action' => $this->runAdminActionBot($viewer),
                default => null,
            };

            if ($event !== null) {
                $events[] = $event;
            }
        }

        return [
            'wave_size' => $waveSize,
            'events' => $events,
        ];
    }

    private function pickRoleAction(?User $viewer): string
    {
        if ($viewer?->isBengkel()) {
            $pool = ['customer_booking', 'customer_booking', 'customer_booking', 'customer_review', 'admin_action'];
            return $pool[array_rand($pool)];
        }

        if ($viewer?->isCustomer()) {
            $pool = ['workshop_progress', 'workshop_progress', 'workshop_progress', 'workshop_reply', 'admin_action'];
            return $pool[array_rand($pool)];
        }

        $pool = ['customer_booking', 'customer_booking', 'workshop_progress', 'customer_review', 'workshop_reply', 'admin_action'];
        return $pool[array_rand($pool)];
    }

    private function runCustomerBookingBot(?User $viewer): ?array
    {
        $customers = User::where('role', 'customer')->where('is_active', true)->inRandomOrder()->take(5)->get();
        if ($customers->isEmpty()) {
            return null;
        }
        $customer = $customers->random();

        $workshop = null;
        if ($viewer?->isBengkel() && random_int(1, 100) <= 80) {
            $workshop = $viewer->workshops()->with('services')->first();
        }
        if (!$workshop) {
            $workshop = Workshop::active()->has('services')->with('services')->inRandomOrder()->first();
        }
        if (!$workshop || $workshop->services->isEmpty()) {
            return null;
        }

        $services = $workshop->services->shuffle()->take(random_int(1, min(2, $workshop->services->count())));
        $total = (int) $services->sum('price');
        $vehicle = Vehicle::where('user_id', $customer->id)->inRandomOrder()->first();
        $paymentMethod = PaymentMethod::where('is_active', true)->inRandomOrder()->first() ?? PaymentMethod::first();
        $date = now()->addDays(random_int(0, 3));
        $slots = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00'];
        $time = $slots[array_rand($slots)];
        $notesPool = [
            'Tolong cek bunyi rem depan sekalian.',
            'Servis berkala rutin sebelum perjalanan luar kota.',
            'Mohon dicek tekanan angin dan kondisi aki.',
            null,
        ];
        $notes = $notesPool[array_rand($notesPool)];

        $booking = DB::transaction(function () use ($customer, $workshop, $vehicle, $date, $time, $notes, $total, $services, $paymentMethod) {
            $created = Booking::create([
                'user_id' => $customer->id,
                'workshop_id' => $workshop->id,
                'vehicle_id' => $vehicle?->id,
                'booking_date' => $date->toDateString(),
                'booking_time' => $time,
                'notes' => $notes,
                'status' => 'pending',
                'total_price' => $total,
            ]);

            foreach ($services as $svc) {
                BookingDetail::create([
                    'booking_id' => $created->id,
                    'service_id' => $svc->id,
                    'price' => $svc->price,
                ]);
            }

            if ($paymentMethod) {
                Transaction::create([
                    'booking_id' => $created->id,
                    'payment_method_id' => $paymentMethod->id,
                    'amount' => $total,
                    'status' => 'pending',
                ]);
            }

            return $created;
        });

        if ($workshop->user_id) {
            AppNotification::notify(
                (int) $workshop->user_id,
                'Booking Baru ' . $booking->booking_code,
                $customer->name . ' memesan servis di ' . $workshop->name . ' untuk ' . $date->format('d M Y') . ' pukul ' . $time . '.',
                route('workshop.bookings'),
                'booking'
            );
        }

        foreach (User::where('role', 'admin')->where('is_active', true)->pluck('id') as $adminId) {
            AppNotification::notify(
                (int) $adminId,
                'Booking Masuk ' . $booking->booking_code,
                $customer->name . ' menjadwalkan servis di ' . $workshop->name . ' (Rp' . number_format($total, 0, ',', '.') . ').',
                route('admin.bookings'),
                'booking'
            );
        }

        if ($viewer && $viewer->isCustomer()) {
            AppNotification::notify(
                (int) $viewer->id,
                'Aktivitas Komunitas OtoGap',
                $customer->name . ' baru saja memesan servis di ' . $workshop->name . '.',
                route('workshops.show', $workshop->slug),
                'info'
            );
        }

        return [
            'role' => 'customer',
            'title' => 'Booking Baru ' . $booking->booking_code,
            'summary' => $customer->name . ' -> ' . $workshop->name,
        ];
    }

    private function runCustomerReviewBot(?User $viewer): ?array
    {
        $workshop = null;
        if ($viewer?->isBengkel() && random_int(1, 100) <= 80) {
            $workshop = $viewer->workshops()->first();
        }
        $workshop = $workshop ?? Workshop::active()->inRandomOrder()->first();
        $customer = User::where('role', 'customer')->where('is_active', true)->inRandomOrder()->first();

        if (!$workshop || !$customer) {
            return null;
        }

        $comments = [
            'Mekanik komunikatif dan estimasi biaya dijelaskan dengan transparan.',
            'Pengerjaan rapi sesuai jadwal booking, ruang tunggu juga nyaman.',
            'Hasil tune-up terasa langsung, tarikan motor kembali enteng.',
            'Pelayanan cepat, hasil inspeksi komponen dicatat lengkap.',
        ];

        $rating = random_int(4, 5);
        $comment = $comments[array_rand($comments)];

        Review::create([
            'user_id' => $customer->id,
            'workshop_id' => $workshop->id,
            'booking_id' => null,
            'rating' => $rating,
            'comment' => $comment,
        ]);

        if ($workshop->user_id) {
            AppNotification::notify(
                (int) $workshop->user_id,
                "Ulasan Baru ({$rating}/5) di {$workshop->name}",
                $customer->name . ': "' . $comment . '"',
                route('workshop.reviews'),
                'info'
            );
        }

        return [
            'role' => 'customer',
            'title' => "Ulasan {$rating}/5 di {$workshop->name}",
            'summary' => $customer->name . ' memberi ulasan baru',
        ];
    }

    private function runWorkshopProgressBot(?User $viewer): ?array
    {
        $booking = null;
        if ($viewer?->isCustomer()) {
            $booking = Booking::where('user_id', $viewer->id)
                ->whereIn('status', ['pending', 'confirmed', 'on_process'])
                ->with(['workshop', 'bookingDetails.service', 'transaction'])
                ->inRandomOrder()
                ->first();
        }
        if (!$booking) {
            $booking = Booking::whereIn('status', ['pending', 'confirmed', 'on_process'])
                ->with(['workshop', 'bookingDetails.service', 'transaction', 'user'])
                ->inRandomOrder()
                ->first();
        }
        if (!$booking || !$booking->workshop) {
            return $this->runCustomerBookingBot($viewer);
        }

        $nextStatus = match ($booking->status) {
            'pending' => 'confirmed',
            'confirmed' => 'on_process',
            'on_process' => 'completed',
            default => null,
        };

        if (!$nextStatus) {
            return null;
        }

        $booking->update(['status' => $nextStatus]);
        $workshop = $booking->workshop;

        if ($nextStatus === 'completed') {
            if ($booking->transaction && $booking->transaction->status !== 'paid') {
                $booking->transaction->update(['status' => 'paid', 'paid_at' => now()]);
            }

            $serviceName = $booking->bookingDetails->pluck('service.name')->filter()->implode(', ') ?: 'Servis Berkala';
            $inspectionStatuses = ['baik', 'baik', 'baik', 'pantau'];

            ServiceHistory::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'user_id' => $booking->user_id,
                    'workshop_id' => $booking->workshop_id,
                    'vehicle_id' => $booking->vehicle_id,
                    'service_name' => $serviceName,
                    'description' => $booking->notes,
                    'cost' => $booking->total_price,
                    'odometer_km' => random_int(12000, 68000),
                    'inspection_report' => InspectionReport::normalize([
                        'oli_mesin' => 'baik',
                        'sistem_rem' => $inspectionStatuses[array_rand($inspectionStatuses)],
                        'kondisi_ban' => $inspectionStatuses[array_rand($inspectionStatuses)],
                        'aki_kelistrikan' => 'baik',
                        'filter_udara' => $inspectionStatuses[array_rand($inspectionStatuses)],
                    ]),
                    'mechanic_notes' => 'Pemeriksaan mekanik selesai. Disarankan cek ulang rutin 3 bulan lagi.',
                    'service_date' => $booking->booking_date,
                    'next_service_date' => $booking->booking_date->copy()->addMonths(3),
                ]
            );
        }

        $labels = [
            'confirmed' => 'Dikonfirmasi',
            'on_process' => 'Sedang Dikerjakan',
            'completed' => 'Selesai & Lunas',
        ];
        $statusLabel = $labels[$nextStatus] ?? $nextStatus;

        AppNotification::notify(
            (int) $booking->user_id,
            "Booking {$booking->booking_code}: {$statusLabel}",
            "{$workshop->name} memperbarui status servis Anda menjadi {$statusLabel}.",
            $nextStatus === 'completed' ? route('customer.service-history') : route('customer.bookings'),
            $nextStatus === 'completed' ? 'payment' : 'status'
        );

        foreach (User::where('role', 'admin')->where('is_active', true)->pluck('id') as $adminId) {
            AppNotification::notify(
                (int) $adminId,
                "Update {$booking->booking_code} ({$statusLabel})",
                "{$workshop->name} memperbarui progres booking {$booking->booking_code}.",
                route('admin.bookings'),
                'status'
            );
        }

        return [
            'role' => 'bengkel',
            'title' => "Update {$booking->booking_code}: {$statusLabel}",
            'summary' => $workshop->name . ' memproses antrean',
        ];
    }

    private function runWorkshopReplyBot(): ?array
    {
        $review = Review::whereNull('workshop_reply')
            ->with(['workshop', 'user'])
            ->inRandomOrder()
            ->first();

        if (!$review || !$review->workshop) {
            return null;
        }

        $replies = [
            'Terima kasih banyak atas kepercayaannya! Kami siap melayani servis kendaraan Anda berikutnya.',
            'Terima kasih atas ulasannya. Sampai jumpa di perawatan berkala selanjutnya.',
            'Senang mendengar servis berjalan lancar. Jangan ragu hubungi kami jika butuh bantuan darurat.',
        ];
        $reply = $replies[array_rand($replies)];

        $review->update([
            'workshop_reply' => $reply,
            'replied_at' => now(),
        ]);

        AppNotification::notify(
            (int) $review->user_id,
            'Balasan Ulasan dari ' . $review->workshop->name,
            $review->workshop->name . ' membalas ulasan Anda.',
            route('workshops.show', $review->workshop->slug),
            'info'
        );

        return [
            'role' => 'bengkel',
            'title' => 'Balasan Ulasan ' . $review->workshop->name,
            'summary' => 'Membalas ulasan ' . ($review->user?->name ?? 'pelanggan'),
        ];
    }

    private function runAdminActionBot(?User $viewer): ?array
    {
        $unverified = Workshop::where('is_verified', false)->inRandomOrder()->first();
        if ($unverified) {
            $unverified->update(['is_verified' => true]);

            if ($unverified->user_id) {
                AppNotification::notify(
                    (int) $unverified->user_id,
                    'Selamat! Bengkel Anda Terverifikasi',
                    "{$unverified->name} telah diverifikasi oleh Admin OtoGap dan mendapat lencana resmi.",
                    route('workshop.dashboard'),
                    'payment'
                );
            }

            AdminAuditLog::record(
                'bot.workshop.verify',
                "Bot Admin memverifikasi bengkel {$unverified->name}",
                'Workshop',
                $unverified->id
            );

            return [
                'role' => 'admin',
                'title' => "Verifikasi Mitra {$unverified->name}",
                'summary' => 'Admin memverifikasi bengkel baru',
            ];
        }

        if ($viewer) {
            $tips = [
                ['Promo Servis Berkala Aktif', 'Pakai kode HEMAT20 untuk diskon 20% servis kendaraan minggu ini.', '/promo'],
                ['Pantau Antrean Bengkel Terkini', 'Cek jadwal booking terbaru dan pastikan konfirmasi antrean tepat waktu.', $viewer->isBengkel() ? '/workshop/bookings' : ($viewer->isAdmin() ? '/admin/bookings' : '/customer/bookings')],
                ['Layanan Darurat Jalan 24 Jam', 'Kendaraan mogok di jalan? Akses menu Darurat SOS untuk kirim GPS ke bengkel terdekat.', '/darurat'],
            ];
            $pick = $tips[array_rand($tips)];

            AppNotification::notify((int) $viewer->id, $pick[0], $pick[1], $pick[2], 'info');

            return [
                'role' => 'admin',
                'title' => $pick[0],
                'summary' => 'Siaran informasi sistem OtoGap',
            ];
        }

        return null;
    }
}
