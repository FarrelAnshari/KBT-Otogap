<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Booking;
use App\Models\Favorite;
use App\Models\ServiceHistory;
use App\Models\Vehicle;
use App\Support\ServiceReminder;
use App\Support\VehicleTaxReminder;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $activeBookings = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'on_process'])
            ->with('workshop')
            ->orderByDesc('created_at')
            ->get();
        $recentBookings = Booking::where('user_id', $user->id)
            ->with('workshop')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();
        $totalBookings = Booking::where('user_id', $user->id)->count();
        $favoriteCount = Favorite::where('user_id', $user->id)->count();

        $dueReminders = ServiceHistory::where('user_id', $user->id)
            ->whereNotNull('next_service_date')
            ->with(['vehicle', 'workshop'])
            ->orderBy('next_service_date')
            ->get()
            ->map(function ($history) {
                return [
                    'history' => $history,
                    'reminder' => ServiceReminder::classify($history->next_service_date),
                ];
            })
            ->filter(fn ($item) => in_array($item['reminder']['status'], ['overdue', 'due_soon'], true))
            ->take(3)
            ->values();

        $favWorkshops = Favorite::where('user_id', $user->id)
            ->with(['workshop.city', 'workshop.district'])
            ->with(['workshop' => fn ($q) => $q->withAvg('reviews', 'rating')])
            ->take(3)
            ->get();

        $taxAlerts = Vehicle::where('user_id', $user->id)
            ->whereNotNull('tax_due_date')
            ->orderBy('tax_due_date')
            ->get()
            ->map(fn ($vehicle) => [
                'vehicle' => $vehicle,
                'tax' => VehicleTaxReminder::classify($vehicle->tax_due_date),
            ])
            ->filter(fn ($item) => in_array($item['tax']['status'], ['overdue', 'due_soon'], true))
            ->values();

        return view('dashboard.customer', compact('user', 'activeBookings', 'recentBookings', 'totalBookings', 'favoriteCount', 'dueReminders', 'favWorkshops', 'taxAlerts'));
    }

    public function bookings()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['workshop', 'vehicle', 'transaction.paymentMethod'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('dashboard.customer-bookings', compact('bookings'));
    }

    public function cancelBooking($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->with(['transaction', 'workshop'])
            ->firstOrFail();

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya booking berstatus Menunggu yang dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        if ($booking->transaction && $booking->transaction->status === 'pending') {
            $booking->transaction->update(['status' => 'failed']);
        }

        if ($booking->workshop?->user_id) {
            AppNotification::notify(
                (int) $booking->workshop->user_id,
                'Booking Dibatalkan ' . $booking->booking_code,
                auth()->user()->name . ' membatalkan booking ' . $booking->booking_code . '.',
                route('workshop.bookings'),
                'warning'
            );
        }

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    public function rescheduleBooking(Request $request, $id)
    {
        $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|string|max:10',
        ]);

        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->with('workshop')
            ->firstOrFail();

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya booking berstatus Menunggu yang dapat dijadwalkan ulang.');
        }

        if ($booking->workshop && $booking->workshop->isClosedOnDate((string) $request->booking_date)) {
            return back()->with('error', 'Bengkel libur pada tanggal yang dipilih. Silakan pilih tanggal lain.');
        }

        $slotCount = Booking::where('workshop_id', $booking->workshop_id)
            ->whereDate('booking_date', $request->booking_date)
            ->where('booking_time', $request->booking_time)
            ->where('status', '!=', 'cancelled')
            ->where('id', '!=', $booking->id)
            ->count();

        $capacity = $booking->workshop ? $booking->workshop->slotCapacity() : 2;
        if ($slotCount >= $capacity) {
            return back()->with('error', 'Slot jam ' . $request->booking_time . ' pada tanggal tersebut sudah penuh. Silakan pilih jam lain.');
        }

        $booking->update([
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
        ]);

        if ($booking->workshop?->user_id) {
            AppNotification::notify(
                (int) $booking->workshop->user_id,
                'Jadwal Diubah ' . $booking->booking_code,
                auth()->user()->name . ' mengubah jadwal ' . $booking->booking_code . ' ke ' . $booking->booking_date->format('d M Y') . ' pukul ' . $booking->booking_time . '.',
                route('workshop.bookings'),
                'booking'
            );
        }

        return back()->with('success', 'Jadwal booking ' . $booking->booking_code . ' berhasil diperbarui.');
    }

    public function favorites()
    {
        $favorites = Favorite::where('user_id', auth()->id())
            ->with('workshop.city', 'workshop.district')
            ->withCount(['workshop' => function ($query) {
                $query->withCount('reviews');
            }])
            ->get();

        return view('dashboard.customer-favorites', compact('favorites'));
    }

    public function toggleFavorite(Request $request)
    {
        $validated = $request->validate([
            'workshop_id' => 'required|integer|exists:workshops,id',
        ]);
        $workshopId = (int) $validated['workshop_id'];

        $existing = Favorite::where('user_id', auth()->id())
            ->where('workshop_id', $workshopId)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['status' => 'removed', 'message' => 'Dihapus dari favorit.']);
        }

        Favorite::create([
            'user_id' => auth()->id(),
            'workshop_id' => $workshopId,
        ]);

        return response()->json(['status' => 'added', 'message' => 'Ditambahkan ke favorit.']);
    }

    public function vehicles()
    {
        $vehicles = Vehicle::where('user_id', auth()->id())->get();
        return view('dashboard.customer-vehicles', compact('vehicles'));
    }

    public function storeVehicle(Request $request)
    {
        $request->validate([
            'brand' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'vehicle_category' => 'nullable|in:mobil,motor',
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|max:20',
            'color' => 'nullable|string|max:50',
            'tax_due_date' => 'nullable|date',
        ], [
            'brand.required' => 'Merk kendaraan wajib diisi.',
            'type.required' => 'Model kendaraan wajib diisi.',
            'vehicle_category.in' => 'Jenis kendaraan harus Mobil atau Motor.',
            'year.required' => 'Tahun kendaraan wajib diisi.',
            'license_plate.required' => 'Nomor polisi wajib diisi.',
            'tax_due_date.date' => 'Tanggal jatuh tempo pajak STNK tidak valid.',
        ]);

        try {
            $vehicle = Vehicle::create([
                'user_id' => auth()->id(),
                'name' => $request->brand . ' ' . $request->type,
                'brand' => $request->brand,
                'type' => $request->type,
                'vehicle_category' => $request->input('vehicle_category', 'mobil'),
                'year' => $request->year,
                'license_plate' => $request->license_plate,
                'color' => $request->color,
                'tax_due_date' => $request->filled('tax_due_date') ? $request->input('tax_due_date') : null,
            ]);

            // Redirect back to booking page if coming from there
            if ($request->from_booking) {
                return redirect()->route('bookings.create', ['workshop_id' => $request->workshop_id])
                    ->with('success', 'Kendaraan berhasil ditambahkan. Silakan pilih kendaraan Anda.');
            }

            return redirect()->route('customer.vehicles')->with('success', 'Kendaraan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menambahkan kendaraan.');
        }
    }

    public function editVehicle($id)
    {
        $vehicle = Vehicle::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $vehicles = Vehicle::where('user_id', auth()->id())->get();
        return view('dashboard.customer-vehicles', compact('vehicles', 'vehicle'));
    }

    public function updateVehicle(Request $request, $id)
    {
        $vehicle = Vehicle::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        $request->validate([
            'brand' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'vehicle_category' => 'nullable|in:mobil,motor',
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|max:20',
            'color' => 'nullable|string|max:50',
            'tax_due_date' => 'nullable|date',
        ]);

        try {
            $vehicle->update([
                'name' => $request->brand . ' ' . $request->type,
                'brand' => $request->brand,
                'type' => $request->type,
                'vehicle_category' => $request->input('vehicle_category', $vehicle->vehicle_category ?? 'mobil'),
                'year' => $request->year,
                'license_plate' => $request->license_plate,
                'color' => $request->color,
                'tax_due_date' => $request->filled('tax_due_date') ? $request->input('tax_due_date') : null,
            ]);

            return redirect()->route('customer.vehicles')->with('success', 'Kendaraan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui kendaraan.');
        }
    }

    public function destroyVehicle($id)
    {
        try {
            $vehicle = Vehicle::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
            $vehicle->delete();
            return redirect()->route('customer.vehicles')->with('success', 'Kendaraan berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus kendaraan.');
        }
    }

    public function serviceHistory(Request $request)
    {
        $userId = auth()->id();
        $vehicles = Vehicle::where('user_id', $userId)->get();

        $query = ServiceHistory::where('user_id', $userId)
            ->with(['workshop', 'vehicle', 'booking'])
            ->orderByDesc('service_date');

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', (int) $request->input('vehicle_id'));
        }

        $totalCost = (int) (clone $query)->sum('cost');
        $totalServices = (clone $query)->count();
        $nextReminder = (clone $query)->whereNotNull('next_service_date')->orderBy('next_service_date')->first();
        $histories = $query->paginate(10)->withQueryString();

        return view('dashboard.customer-service-history', compact(
            'histories',
            'vehicles',
            'totalCost',
            'totalServices',
            'nextReminder'
        ));
    }
}
