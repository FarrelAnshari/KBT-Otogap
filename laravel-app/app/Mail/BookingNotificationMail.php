<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingNotificationMail extends Mailable
{
    use SerializesModels;

    public const KIND_CREATED = 'created';

    public const KIND_STATUS = 'status';

    public function __construct(public Booking $booking, public string $kind = self::KIND_STATUS)
    {
        $this->booking->loadMissing(['user', 'workshop', 'vehicle', 'bookingDetails.service', 'transaction']);
    }

    public function envelope(): Envelope
    {
        $code = $this->booking->booking_code;

        $subject = $this->kind === self::KIND_CREATED
            ? "Booking {$code} berhasil dibuat - OtoGap"
            : "Status booking {$code}: {$this->booking->status_label} - OtoGap";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-notification',
            with: [
                'booking' => $this->booking,
                'kind' => $this->kind,
                'headline' => $this->headline(),
                'invoiceUrl' => route('bookings.invoice', $this->booking->id),
            ],
        );
    }

    public function headline(): string
    {
        if ($this->kind === self::KIND_CREATED) {
            return 'Booking Anda berhasil dibuat';
        }

        return match ($this->booking->status) {
            'confirmed' => 'Booking Anda telah dikonfirmasi',
            'on_process' => 'Kendaraan Anda sedang dikerjakan',
            'completed' => 'Servis Anda telah selesai',
            'cancelled' => 'Booking Anda dibatalkan',
            default => 'Status booking Anda diperbarui',
        };
    }
}
