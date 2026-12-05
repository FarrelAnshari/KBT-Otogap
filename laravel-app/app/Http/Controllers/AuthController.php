<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $throttleKey = Str::transliterate(Str::lower((string) $request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            if (!auth()->user()->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda telah dinonaktifkan.']);
            }

            return $this->redirectByRole();
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => 'nullable|in:customer,bengkel',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $role = in_array($request->input('role'), ['customer', 'bengkel'], true)
            ? $request->input('role')
            : 'customer';

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password, // Auto-hashed by model cast
                'role' => $role,
            ]);

            Auth::login($user);

            $message = $role === 'bengkel'
                ? 'Akun mitra bengkel dibuat! Silakan lengkapi profil dan lokasi bengkel Anda.'
                : 'Registrasi berhasil! Selamat datang di OtoGap.';

            return $this->redirectByRole()->with('success', $message);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors([
                'email' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.',
            ]);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showForgotPassword()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Masukkan alamat email akun Anda.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            $plainToken = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($plainToken),
                    'created_at' => now(),
                ]
            );

            $resetUrl = route('password.reset', ['token' => $plainToken, 'email' => $user->email]);
            Log::info('OtoGap password reset requested', ['email' => $user->email, 'url' => $resetUrl]);

            try {
                Mail::raw(
                    "Halo {$user->name},\n\nKlik tautan berikut untuk mengatur ulang password OtoGap Anda (berlaku 60 menit):\n{$resetUrl}\n\nAbaikan pesan ini jika Anda tidak meminta reset password.",
                    function ($message) use ($user) {
                        $message->to($user->email)->subject('Reset Password Akun OtoGap');
                    }
                );
            } catch (\Throwable $e) {
                Log::warning('Password reset email dispatch skipped: ' . $e->getMessage());
            }

            if (config('app.debug') && config('mail.default') === 'log') {
                return back()->with([
                    'status' => 'Tautan reset password telah dibuat.',
                    'dev_reset_url' => $resetUrl,
                ]);
            }
        }

        return back()->with('status', 'Jika email terdaftar, tautan reset password telah dikirim ke kotak masuk Anda.');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withInput(['email' => $request->email])->withErrors([
                'email' => 'Token reset password tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        if ($record->created_at && Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withInput(['email' => $request->email])->withErrors([
                'email' => 'Token reset password telah kedaluwarsa. Silakan ajukan ulang.',
            ]);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        $user->update(['password' => $request->password]);
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('status', 'Password berhasil diperbarui. Silakan masuk dengan password baru Anda.');
    }

    private function redirectByRole()
    {
        return match(auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'bengkel' => redirect()->route('workshop.dashboard'),
            'customer' => redirect()->route('customer.dashboard'),
            default => redirect()->route('home'),
        };
    }
}