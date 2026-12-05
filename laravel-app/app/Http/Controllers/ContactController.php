<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $throttleKey = 'contact:' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withInput()->with('error', "Terlalu banyak pengiriman pesan. Silakan tunggu {$seconds} detik.");
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:30',
            'subject' => 'required|string|max:160',
            'message' => 'required|string|max:2000',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'subject.required' => 'Subjek pesan wajib diisi.',
            'message.required' => 'Isi pesan wajib diisi.',
        ]);

        ContactMessage::create($validated);
        RateLimiter::hit($throttleKey, 60);

        foreach (User::where('role', 'admin')->where('is_active', true)->pluck('id') as $adminId) {
            AppNotification::notify(
                (int) $adminId,
                'Pesan Kontak Baru: ' . $validated['subject'],
                $validated['name'] . ' (' . $validated['email'] . ') mengirim pesan melalui Hubungi Kami.',
                route('admin.messages'),
                'info'
            );
        }

        return redirect()->route('contact.show')->with('success', 'Pesan Anda telah kami terima! Tim OtoGap akan segera menindaklanjuti.');
    }
}
