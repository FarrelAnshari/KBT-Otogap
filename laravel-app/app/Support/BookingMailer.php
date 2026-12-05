<?php

namespace App\Support;

use App\Mail\BookingNotificationMail;
use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingMailer
{
    /**
     * Send a transactional booking email to the customer.
     * Never throws: email problems must not block booking or workshop workflows.
     */
    public static function send(Booking $booking, string $kind = BookingNotificationMail::KIND_STATUS): bool
    {
        try {
            $booking->loadMissing('user');
            $email = $booking->user?->email;

            if (!$email) {
                return false;
            }

            Mail::to($email)->send(new BookingNotificationMail($booking, $kind));

            return true;
        } catch (\Throwable $e) {
            Log::warning('Booking email failed: ' . $e->getMessage(), ['booking_id' => $booking->id]);

            return false;
        }
    }
}
