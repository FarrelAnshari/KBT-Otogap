<?php

namespace App\Support;

use App\Models\Booking;

class PromoCode
{
    public static function evaluate(?string $rawCode, int $subtotal, int $userId): array
    {
        $code = strtoupper(trim((string) $rawCode));

        if ($code === '') {
            return [
                'valid' => false,
                'code' => null,
                'discount' => 0,
                'message' => 'Masukkan kode promo terlebih dahulu.',
            ];
        }

        if ($subtotal <= 0) {
            return [
                'valid' => false,
                'code' => null,
                'discount' => 0,
                'message' => 'Pilih minimal satu layanan sebelum menerapkan promo.',
            ];
        }

        if ($code === 'HEMAT20') {
            $discount = min(100000, (int) round($subtotal * 0.20));
            return [
                'valid' => true,
                'code' => 'HEMAT20',
                'discount' => $discount,
                'message' => 'Promo HEMAT20 diterapkan (diskon 20%, maks. Rp100.000).',
            ];
        }

        if ($code === 'SERVIS10') {
            $discount = min(50000, (int) round($subtotal * 0.10));
            return [
                'valid' => true,
                'code' => 'SERVIS10',
                'discount' => $discount,
                'message' => 'Promo SERVIS10 diterapkan (diskon 10%, maks. Rp50.000).',
            ];
        }

        if ($code === 'OTOGAP50') {
            $hasPrior = Booking::where('user_id', $userId)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($hasPrior) {
                return [
                    'valid' => false,
                    'code' => null,
                    'discount' => 0,
                    'message' => 'Kode OTOGAP50 hanya berlaku untuk booking pertama Anda.',
                ];
            }

            if ($subtotal < 100000) {
                return [
                    'valid' => false,
                    'code' => null,
                    'discount' => 0,
                    'message' => 'Minimal transaksi Rp100.000 untuk kode OTOGAP50.',
                ];
            }

            return [
                'valid' => true,
                'code' => 'OTOGAP50',
                'discount' => 50000,
                'message' => 'Promo pengguna baru OTOGAP50 diterapkan (potongan Rp50.000).',
            ];
        }

        return [
            'valid' => false,
            'code' => null,
            'discount' => 0,
            'message' => 'Kode promo tidak ditemukan atau sudah berakhir.',
        ];
    }
}
