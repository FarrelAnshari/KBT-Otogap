<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Workshop;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $workshop = Workshop::with('services')->findOrFail($request->workshop_id);
        $vehicles = auth()->user()->vehicles;

        return view('bookings.create', compact('workshop', 'vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'workshop_id' => 'required|exists:workshops,id',
            'vehicle_id' => [
                'required',
                Rule::exists('vehicles', 'id')->where(fn($q) => $q->where('user_id', auth()->id())),
            ],
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|string',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id',
            'notes' => 'nullable|string|max:500',
        ], [
            'workshop_id.required' => 'Bengkel wajib dipilih.',
            'vehicle_id.required' => 'Kendaraan wajib dipilih.',
            'vehicle_id.exists' => 'Kendaraan tidak ditemukan di garasi Anda.',
            'booking_date.required' => 'Tanggal booking wajib diisi.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'booking_time.required' => 'Jam booking wajib diisi.',
            'services.required' => 'Pilih minimal satu layanan.',
            'services.min' => 'Pilih minimal satu layanan.',
        ]);

        try {
            $workshop = Workshop::findOrFail($request->workshop_id);

            $totalPrice = 0;
            $serviceData = [];

            foreach ($request->services as $serviceId) {
                $service = $workshop->services()->where('id', $serviceId)->first();
                if ($service) {
                    $totalPrice += $service->price;
                    $serviceData[] = ['service_id' => $serviceId, 'price' => $service->price];
                }
            }

            if (empty($serviceData)) {
                return back()->withInput()->with('error', 'Layanan yang dipilih tidak valid untuk bengkel ini.');
            }

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'workshop_id' => $request->workshop_id,
                'vehicle_id' => $request->vehicle_id,
                'booking_date' => $request->booking_date,
                'booking_time' => $request->booking_time,
                'notes' => $request->notes,
                'status' => 'pending',
                'total_price' => $totalPrice,
            ]);

            foreach ($serviceData as $detail) {
                BookingDetail::create(array_merge($detail, ['booking_id' => $booking->id]));
            }

            return redirect()->route('customer.bookings')
                ->with('success', 'Booking berhasil dibuat! Menunggu konfirmasi dari bengkel.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal membuat booking. Silakan coba lagi.');
        }
    }
}