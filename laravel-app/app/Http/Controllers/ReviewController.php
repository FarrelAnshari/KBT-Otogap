<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'workshop_id' => 'required|exists:workshops,id',
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ], [
            'comment.required' => 'Komentar wajib diisi. Silakan berikan ulasan Anda.',
        ]);

        try {
            $booking = Booking::where('id', $request->booking_id)
                ->where('user_id', auth()->id())
                ->where('workshop_id', $request->workshop_id)
                ->first();

            if (!$booking || $booking->status !== 'completed') {
                return back()->with('error', 'Ulasan hanya dapat diberikan untuk booking Anda sendiri yang telah selesai.');
            }

            // Check if already reviewed
            $existing = Review::where('user_id', auth()->id())
                ->where('booking_id', $request->booking_id)
                ->first();

            if ($existing) {
                return back()->with('error', 'Anda sudah memberikan review untuk booking ini.');
            }

            Review::create([
                'user_id' => auth()->id(),
                'workshop_id' => $request->workshop_id,
                'booking_id' => $request->booking_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            return back()->with('success', 'Review berhasil dikirim. Terima kasih!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim review.');
        }
    }

    public function update(Request $request, $id)
    {
        $review = Review::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($request->only(['rating', 'comment']));
        return back()->with('success', 'Review berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $review = Review::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $review->delete();
        return back()->with('success', 'Review berhasil dihapus.');
    }
}