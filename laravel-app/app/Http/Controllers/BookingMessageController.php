<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Booking;
use App\Models\BookingMessage;
use Illuminate\Http\Request;

class BookingMessageController extends Controller
{
    public function store(Request $request, $bookingId)
    {
        $booking = Booking::with(['workshop', 'user'])->findOrFail($bookingId);
        $user = auth()->user();

        $isOwner = (int) $booking->user_id === (int) $user->id;
        $isWorkshopOwner = $booking->workshop && (int) $booking->workshop->user_id === (int) $user->id;
        $isAdmin = $user->role === 'admin';

        if (!$isOwner && !$isWorkshopOwner && !$isAdmin) {
            abort(403, 'Anda tidak memiliki akses ke diskusi booking ini.');
        }

        $validated = $request->validate([
            'body' => 'required|string|min:2|max:1000',
        ], [
            'body.required' => 'Pesan wajib diisi.',
            'body.min' => 'Pesan minimal 2 karakter.',
            'body.max' => 'Pesan maksimal 1000 karakter.',
        ]);

        $cleanBody = trim($validated['body']);

        BookingMessage::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'sender_role' => $user->role,
            'body' => $cleanBody,
        ]);

        $recipientId = $isOwner
            ? $booking->workshop?->user_id
            : $booking->user_id;

        if ($recipientId && (int) $recipientId !== (int) $user->id) {
            AppNotification::notify(
                (int) $recipientId,
                'Pesan Baru ' . $booking->booking_code,
                $user->name . ': ' . \Illuminate\Support\Str::limit($cleanBody, 90),
                route('bookings.invoice', $booking->id) . '#booking-messages',
                'message'
            );
        }

        return redirect(route('bookings.invoice', $booking->id) . '#booking-messages')
            ->with('success', 'Pesan berhasil dikirim.');
    }
}
