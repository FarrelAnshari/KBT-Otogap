<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiBookingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $bookings = Booking::where('user_id', $user->id)
            ->with(['workshop', 'service'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        $request->validate([
            'workshop_id' => 'required|exists:workshops,id',
            'service_id' => 'nullable|exists:services,id',
            'tanggal' => 'required|date|after:today',
            'jam' => 'required',
            'kendaraan_id' => 'nullable|exists:vehicles,id',
            'catatan' => 'nullable|string|max:500',
        ]);

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'workshop_id' => $request->workshop_id,
            'service_id' => $request->service_id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'kendaraan_id' => $request->kendaraan_id,
            'catatan' => $request->catatan,
            'status' => 'pending',
        ]);

        $booking->load(['workshop', 'service']);

        return response()->json($booking, 201);
    }
}