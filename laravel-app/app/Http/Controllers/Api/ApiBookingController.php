<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\PaymentMethod;
use App\Models\Promo;
use App\Models\Transaction;
use App\Models\Workshop;
use App\Support\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ApiBookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::where('user_id', $request->user()->id)
            ->with(['workshop', 'vehicle', 'bookingDetails.service', 'transaction.paymentMethod'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'workshop_id' => 'required|exists:workshops,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|string|max:10',
            'vehicle_id' => [
                'nullable',
                Rule::exists('vehicles', 'id')->where(fn ($q) => $q->where('user_id', $user->id)),
            ],
            'services' => 'nullable|array|min:1',
            'services.*' => 'exists:services,id',
            'service_id' => 'nullable|exists:services,id',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'promo_code' => 'nullable|string|max:40',
            'notes' => 'nullable|string|max:500',
        ]);

        $workshop = Workshop::with('services')->findOrFail($validated['workshop_id']);

        if ($workshop->isClosedOnDate((string) $validated['booking_date'])) {
            return response()->json([
                'message' => 'Bengkel tutup pada tanggal yang dipilih.',
            ], 422);
        }

        $serviceIds = $validated['services'] ?? ($validated['service_id'] ? [$validated['service_id']] : []);
        if (empty($serviceIds)) {
            return response()->json([
                'message' => 'Pilih minimal satu layanan untuk membuat booking.',
            ], 422);
        }

        $slotCount = Booking::where('workshop_id', $workshop->id)
            ->whereDate('booking_date', $validated['booking_date'])
            ->where('booking_time', $validated['booking_time'])
            ->where('status', '!=', 'cancelled')
            ->count();

        if ($slotCount >= $workshop->slotCapacity()) {
            return response()->json([
                'message' => 'Slot jam tersebut sudah penuh. Silakan pilih jam lain.',
            ], 422);
        }

        $subtotal = 0;
        $serviceData = [];
        foreach ($serviceIds as $serviceId) {
            $service = $workshop->services->firstWhere('id', (int) $serviceId);
            if ($service) {
                $subtotal += (int) $service->price;
                $serviceData[] = ['service_id' => $service->id, 'price' => $service->price];
            }
        }

        if (empty($serviceData)) {
            return response()->json([
                'message' => 'Layanan yang dipilih tidak valid untuk bengkel ini.',
            ], 422);
        }

        $promoResult = PromoCode::evaluate($request->input('promo_code'), $subtotal, $user->id);
        $discountAmount = $promoResult['valid'] ? (int) $promoResult['discount'] : 0;
        $appliedPromoCode = $promoResult['valid'] ? $promoResult['code'] : null;
        $finalTotal = max(0, $subtotal - $discountAmount);

        try {
            $booking = DB::transaction(function () use ($user, $workshop, $validated, $appliedPromoCode, $discountAmount, $finalTotal, $serviceData) {
                $slotCount = Booking::where('workshop_id', $workshop->id)
                    ->whereDate('booking_date', $validated['booking_date'])
                    ->where('booking_time', $validated['booking_time'])
                    ->where('status', '!=', 'cancelled')
                    ->lockForUpdate()
                    ->count();

                if ($slotCount >= $workshop->slotCapacity()) {
                    throw new \RuntimeException('SLOT_FULL');
                }

                $created = Booking::create([
                    'user_id' => $user->id,
                    'workshop_id' => $workshop->id,
                    'vehicle_id' => $validated['vehicle_id'] ?? null,
                    'booking_date' => $validated['booking_date'],
                    'booking_time' => $validated['booking_time'],
                    'notes' => $validated['notes'] ?? null,
                    'promo_code' => $appliedPromoCode,
                    'discount_amount' => $discountAmount,
                    'status' => 'pending',
                    'total_price' => $finalTotal,
                ]);

                if ($appliedPromoCode) {
                    try {
                        if (Schema::hasTable('promos')) {
                            Promo::where('code', $appliedPromoCode)->increment('used_count');
                        }
                    } catch (\Throwable $e) {
                    }
                }

                foreach ($serviceData as $detail) {
                    BookingDetail::create(array_merge($detail, ['booking_id' => $created->id]));
                }

                $paymentMethodId = $validated['payment_method_id']
                    ?? PaymentMethod::where('is_active', true)->first()?->id
                    ?? PaymentMethod::first()?->id;

                if ($paymentMethodId) {
                    Transaction::create([
                        'booking_id' => $created->id,
                        'payment_method_id' => $paymentMethodId,
                        'amount' => $finalTotal,
                        'status' => 'pending',
                    ]);
                }

                return $created;
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'SLOT_FULL') {
                return response()->json([
                    'message' => 'Slot jam tersebut baru saja penuh. Silakan pilih jam lain.',
                ], 422);
            }
            throw $e;
        }

        if ($workshop->user_id) {
            AppNotification::notify(
                (int) $workshop->user_id,
                'Booking Baru ' . $booking->booking_code,
                $user->name . ' menjadwalkan servis pada ' . $booking->booking_date->format('d M Y') . ' pukul ' . $booking->booking_time . '.',
                route('workshop.bookings'),
                'booking'
            );
        }

        $booking->load(['workshop', 'vehicle', 'bookingDetails.service', 'transaction.paymentMethod']);

        return response()->json($booking, 201);
    }
}
