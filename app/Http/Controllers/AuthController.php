<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            if (Auth::user()->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }
            return redirect()->intended(route('customer.dashboard'));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => ['required', 'string', 'min:10', 'max:20', 'regex:/^[0-9+\s-]+$/'],
        ]);

        $otp = (string) random_int(100000, 999999);

        session([
            'pending_registration' => [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'phone' => $request->phone,
                'otp' => $otp,
                'expires_at' => now()->addMinutes(10)->timestamp,
            ],
        ]);

        Log::info('Registration OTP generated.', [
            'phone' => $request->phone,
            'otp' => $otp,
        ]);

        return redirect()->route('register.verify')->with('success', 'Kode verifikasi sudah dibuat. Masukkan OTP yang dikirim ke nomor HP kamu.');
    }

    public function showRegisterVerification()
    {
        $pending = session('pending_registration');

        if (!$pending) {
            return redirect()->route('register')->with('error', 'Mulai pendaftaran dulu.');
        }

        return view('auth.register-verify', compact('pending'));
    }

    public function verifyRegister(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $pending = session('pending_registration');

        if (!$pending) {
            return redirect()->route('register')->with('error', 'Sesi pendaftaran sudah habis. Silakan daftar ulang.');
        }

        if (($pending['expires_at'] ?? 0) < now()->timestamp) {
            session()->forget('pending_registration');
            return redirect()->route('register')->with('error', 'Kode OTP sudah kedaluwarsa. Silakan daftar ulang.');
        }

        if (($pending['otp'] ?? null) !== $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP salah.'])->withInput();
        }

        $user = User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'password' => Hash::make($pending['password']),
            'role' => 'customer',
            'phone' => $pending['phone'],
        ]);

        session()->forget('pending_registration');

        Auth::login($user);

        return redirect()->route('customer.profile')->with('success', 'Nomor HP berhasil diverifikasi. Lengkapi alamat kamu sekarang.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (TransportExceptionInterface $e) {
            Log::error('Password reset email failed to send.', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'email' => 'Email reset gagal dikirim. Cek konfigurasi Gmail SMTP dan App Password.',
            ])->onlyInput('email');
        } catch (\Throwable $e) {
            Log::error('Unexpected password reset error.', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'email' => 'Terjadi masalah saat mengirim email reset. Coba lagi nanti.',
            ])->onlyInput('email');
        }

        if ($status !== Password::RESET_LINK_SENT) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return back()->with('success', 'Link reset password sudah dikirim ke email kamu.');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'request' => $request,
            'token' => $token,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login lagi.');
    }
}
