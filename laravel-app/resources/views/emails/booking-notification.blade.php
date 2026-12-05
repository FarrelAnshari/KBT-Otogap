<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $headline }}</title>
</head>
<body style="margin:0;padding:0;background:#F6F5F2;font-family:Arial,Helvetica,sans-serif;color:#1E2128;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F6F5F2;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#FFFFFF;border:1px solid #E3E1DC;border-radius:12px;overflow:hidden;">
          <tr>
            <td style="background:#1A1D24;padding:18px 24px;">
              <span style="font-size:20px;font-weight:700;color:#FFFFFF;">Oto<span style="color:#F06233;">Gap</span></span>
            </td>
          </tr>
          <tr>
            <td style="padding:24px;">
              <h1 style="margin:0 0 6px;font-size:20px;color:#1E2128;">{{ $headline }}</h1>
              <p style="margin:0 0 18px;font-size:14px;color:#525866;">
                Halo {{ $booking->user->name ?? 'Pelanggan' }}, berikut ringkasan booking Anda di <strong>{{ $booking->workshop->name ?? '-' }}</strong>.
              </p>

              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;border:1px solid #E3E1DC;border-radius:8px;">
                <tr>
                  <td style="padding:10px 14px;color:#525866;width:38%;">Kode Booking</td>
                  <td style="padding:10px 14px;font-weight:700;font-family:Consolas,monospace;">{{ $booking->booking_code }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 14px;color:#525866;border-top:1px solid #E3E1DC;">Status</td>
                  <td style="padding:10px 14px;border-top:1px solid #E3E1DC;font-weight:700;color:#D94E1F;">{{ $booking->status_label }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 14px;color:#525866;border-top:1px solid #E3E1DC;">Jadwal</td>
                  <td style="padding:10px 14px;border-top:1px solid #E3E1DC;">{{ $booking->booking_date?->format('d M Y') }} &middot; {{ $booking->booking_time }}</td>
                </tr>
                @if($booking->vehicle)
                <tr>
                  <td style="padding:10px 14px;color:#525866;border-top:1px solid #E3E1DC;">Kendaraan</td>
                  <td style="padding:10px 14px;border-top:1px solid #E3E1DC;">{{ $booking->vehicle->brand }} {{ $booking->vehicle->type }} ({{ $booking->vehicle->license_plate }})</td>
                </tr>
                @endif
                <tr>
                  <td style="padding:10px 14px;color:#525866;border-top:1px solid #E3E1DC;vertical-align:top;">Layanan</td>
                  <td style="padding:10px 14px;border-top:1px solid #E3E1DC;">
                    @forelse($booking->bookingDetails as $detail)
                      <div>{{ $detail->service->name ?? 'Layanan' }} &mdash; Rp{{ number_format((int) $detail->price, 0, ',', '.') }}</div>
                    @empty
                      <div>-</div>
                    @endforelse
                  </td>
                </tr>
                @if((int) $booking->discount_amount > 0)
                <tr>
                  <td style="padding:10px 14px;color:#525866;border-top:1px solid #E3E1DC;">Diskon {{ $booking->promo_code }}</td>
                  <td style="padding:10px 14px;border-top:1px solid #E3E1DC;color:#15803D;">-Rp{{ number_format((int) $booking->discount_amount, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr>
                  <td style="padding:12px 14px;color:#525866;border-top:1px solid #E3E1DC;">Total</td>
                  <td style="padding:12px 14px;border-top:1px solid #E3E1DC;font-size:18px;font-weight:700;">Rp{{ number_format((int) $booking->total_price, 0, ',', '.') }}</td>
                </tr>
              </table>

              <p style="margin:22px 0 0;">
                <a href="{{ $invoiceUrl }}" style="display:inline-block;background:#D94E1F;color:#FFFFFF;text-decoration:none;font-weight:700;font-size:14px;padding:11px 20px;border-radius:8px;">Lihat Invoice</a>
              </p>

              @if($kind === 'created')
                <p style="margin:18px 0 0;font-size:13px;color:#525866;">Bengkel akan segera mengonfirmasi jadwal Anda. Anda juga bisa melacak status lewat halaman Lacak Booking.</p>
              @endif
            </td>
          </tr>
          <tr>
            <td style="padding:14px 24px;border-top:1px solid #E3E1DC;font-size:12px;color:#7D8494;">
              Email otomatis dari OtoGap. Mohon tidak membalas email ini.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
