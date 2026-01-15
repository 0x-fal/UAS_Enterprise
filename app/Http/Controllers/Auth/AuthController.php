<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\OTPMail;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            return back()->withErrors(['error' => 'Username/Password incorrect'])->withInput();
        }

        $email = $request->email;
        
        // Validasi domain email
        $allowedDomains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com'];
        $emailDomain = substr(strrchr($email, "@"), 1);
        
        if (!in_array($emailDomain, $allowedDomains)) {
            return back()->withErrors(['error' => 'Username/Password incorrect'])->withInput();
        }

        // Cek panjang password
        if (strlen($request->password) < 8) {
            return back()->withErrors(['error' => 'Username/Password incorrect'])->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->hashed_password)) {
            return back()->withErrors(['email' => 'Username/Password incorrect'])->withInput();
        }

        Auth::login($user);
        return redirect('dashboard');
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses registrasi
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $email = $request->email;
        
        // Create user
        $user = User::create([
            'email' => $email,
            'hashed_password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang di Sleepy Panda.');
    }

    // Menampilkan halaman forgot password
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar dalam sistem.',
        ]);

        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $user = User::where('email', $request->email)->first();
        
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        $user->refresh();

        try {
            Mail::to($user->email)->send(new OTPMail($otp, $user->email));
            
            session(['reset_email' => $request->email]);
            
            return redirect()->route('verify-otp')->with('success', 'Kode OTP telah dikirim ke email Anda. Silakan cek inbox atau folder spam.');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email. Error: ' . $e->getMessage()]);
        }
    }

    public function showVerifyOTP()
    {
        if (!session('reset_email')) {
            return redirect()->route('forgot-password');
        }
        return view('auth.verify-otp');
    }

    public function resendOTP()
    {
        $email = session('reset_email');
        
        if (!$email) {
            return redirect()->route('forgot-password')->withErrors(['email' => 'Session expired. Silakan mulai dari awal.']);
        }

        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return redirect()->route('forgot-password')->withErrors(['email' => 'User tidak ditemukan.']);
        }
        
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        try {
            Mail::to($user->email)->send(new OTPMail($otp, $user->email));
            
            return redirect()->route('verify-otp')->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email. Error: ' . $e->getMessage()]);
        }
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ]);

        $email = session('reset_email');
        
        if (!$email) {
            return redirect()->route('forgot-password')->withErrors(['otp' => 'Session expired. Silakan minta OTP baru.']);
        }
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return back()->withErrors(['otp' => 'User tidak ditemukan.']);
        }

        $inputOtp = (string)$request->otp;
        $storedOtp = (string)$user->otp;

        if ($storedOtp === '' || $storedOtp === null) {
            return back()->withErrors(['otp' => 'OTP belum di-generate. Silakan request ulang.']);
        }

        if ($inputOtp !== $storedOtp) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid. Silakan coba lagi atau minta kode baru.']);
        }

        if ($user->otp_expires_at < now()) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kadaluarsa. Silakan minta kode baru.']);
        }

        session(['otp_verified' => true]);
        return redirect()->route('reset-password')->with('success', 'OTP berhasil diverifikasi. Silakan buat password baru.');
    }

    public function showResetPassword()
    {
        if (!session('otp_verified')) {
            return redirect()->route('forgot-password');
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $email = session('reset_email');
        $user = User::where('email', $email)->first();

        $user->update([
            'hashed_password' => Hash::make($request->password),
            'otp' => null,
            'otp_expires_at' => null,
        ]);

        session()->forget(['reset_email', 'otp_verified']);

        return redirect()->route('login')->with('success', 'Password berhasil diubah! Silakan login dengan password baru Anda.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Anda telah logout.');
    }

    // Validasi realtime untuk registrasi (AJAX)
    public function validateRegistration(Request $request)
    {
        $email = $request->email;
        $password = $request->password;
        
        $errors = [];
        $valid = true;

        // Validasi email
        if (empty($email)) {
            $errors['email'] = 'Email tidak boleh kosong';
            $valid = false;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Username/Password incorrect';
            $valid = false;
        } else {
            $allowedDomains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com'];
            $emailDomain = substr(strrchr($email, "@"), 1);
            
            if (!in_array($emailDomain, $allowedDomains)) {
                $errors['email'] = 'Username/Password incorrect';
                $valid = false;
            }
        }

        // Validasi password
        if (empty($password)) {
            $errors['password'] = 'Password tidak boleh kosong';
            $valid = false;
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password harus lebih dari 8 karakter';
            $valid = false;
        }

        return response()->json([
            'valid' => $valid,
            'errors' => $errors
        ]);
    }
}