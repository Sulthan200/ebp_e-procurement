<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Vendor\Vendor;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    // Tampilkan Form Login
    public function showLoginForm()
    {
        return view('login');
    }

    // Proses Login
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = $request->input('login');
        $loginType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Login sebagai admin
        $user = User::where($loginType, $loginInput)
            ->where('role', 'admin')
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::guard('web')->login($user);
            $request->session()->regenerate();

            // ✅ SweetAlert admin login sukses
            return redirect()->route('dashboard.admin')->with('success_login_admin', 'Anda berhasil login sebagai Admin.');
        }

        // Login sebagai vendor
        $vendor = Vendor::where($loginType, $loginInput)->first();

        if ($vendor && Hash::check($request->password, $vendor->password)) {
            // ✅ Validasi status approval
            if ($vendor->approval_status !== 'approved') {
                return redirect()->back()->with('not_approved', 'Akun Anda belum disetujui oleh admin.');
            }

            Auth::guard('vendor')->login($vendor);
            $request->session()->regenerate();

            // ✅ SweetAlert vendor login sukses
            return redirect()->route('dashboard.vendor')->with('success_login_vendor', 'Login berhasil sebagai vendor!');
        }

        return redirect()->back()->withErrors([
            'login' => 'Username/email atau password salah, atau tidak memiliki akses.',
        ]);
    }

    // Proses Logout
    public function logout(Request $request)
    {
        $role = Auth::guard('web')->check() ? 'admin' : (Auth::guard('vendor')->check() ? 'vendor' : null);

        Auth::logout();
        Auth::guard('vendor')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($role === 'admin') {
            return redirect('/')->with('logout_success', 'Anda berhasil logout sebagai admin.');
        } elseif ($role === 'vendor') {
            return redirect('/')->with('logout_success', 'Anda berhasil logout sebagai vendor.');
        }

        return redirect('/login');
    }

    // Tampilkan Form Lupa Password
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    // Kirim Link Reset ke Email
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::broker('vendors')->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    // Tampilkan Form Reset Password
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // Simpan Password Baru
    // Simpan Password Baru
public function resetPassword(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::broker('vendors')->reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
}
}
