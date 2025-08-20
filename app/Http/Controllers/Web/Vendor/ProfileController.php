<?php

namespace App\Http\Controllers\Web\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Menampilkan profil vendor
    public function index()
    {
        $vendor = Auth::guard('vendor')->user();
        return view('vendor.profile.index', compact('vendor'));
    }

    // Menampilkan form ubah password khusus vendor login
    public function showResetForm()
    {
        return view('vendor.profile.reset-password'); // view baru untuk vendor login
    }

    // Proses simpan password baru
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        $vendor = Auth::guard('vendor')->user();

        $vendor->update([
            'password' => Hash::make($request->password),
        ]);

        // Logout vendor agar dipaksa login ulang
        Auth::guard('vendor')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Password berhasil diubah, silakan login kembali.');
    }
}
