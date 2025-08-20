<?php

namespace App\Http\Controllers\Web\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function requestRegistration(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:vendors,email',
        ]);

        $existing = DB::table('pre_vendor_registrations')->where('email', $validated['email'])->first();
        if ($existing) {
            return view('vendor.confirmation', ['email' => $validated['email']]);
        }

        $token = Str::random(64);

        DB::table('pre_vendor_registrations')->insert([
            'email' => $validated['email'],
            'token' => $token,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $link = url("/vendor/register2?token={$token}");

        Mail::send([], [], function ($message) use ($validated, $link) {
            $message->to($validated['email'])
                ->subject('Lanjutkan Registrasi Vendor Anda')
                ->html("
<p>Yth. Calon Vendor,</p>
<p>Terima kasih telah melakukan pendaftaran pada sistem Sourcent.</p>
<p>Untuk melanjutkan proses registrasi, silakan klik tautan di bawah ini:</p>
<p><a href='{$link}' style='color: #007BFF;'>{$link}</a></p>
<p>Jika Anda tidak merasa melakukan pendaftaran ini, abaikan saja email ini.</p>
<br>
<p>Salam hormat,<br><strong>Tim Sourcent</strong></p>
");
        });

        return view('vendor.confirmation', ['email' => $validated['email']]);
    }

    public function showCompleteForm(Request $request)
    {
        $token = $request->query('token');
        $record = DB::table('pre_vendor_registrations')->where('token', $token)->first();

        if (!$record) {
            abort(404, 'Token tidak ditemukan atau sudah tidak berlaku.');
        }

        return view('vendor.register2', [
            'email' => $record->email,
            'token' => $token
        ]);
    }

    public function submitCompleteForm(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:vendors,email',
            'password' => 'required|string|min:6|confirmed',
            'npwp' => [
                'required',
                'regex:/^(\d{15}|\d{2}\.\d{3}\.\d{3}\.\d-\d{3}\.\d{3})$/',
                'unique:vendors,npwp',
            ],
            'category' => 'required|string|max:255',
            'status' => $request->category !== 'Perorangan' ? 'required|in:Pusat,Cabang' : 'nullable|in:Pusat,Cabang',
            'token' => 'required|string'
        ]);

        $record = DB::table('pre_vendor_registrations')->where('token', $validated['token'])->first();
        if (!$record || $record->email !== $validated['email']) {
            return back()->withErrors(['token' => 'Token tidak valid atau tidak cocok.']);
        }

        session([
            'vendor.email' => $validated['email'],
            'vendor.password' => bcrypt($validated['password']),
            'vendor.npwp' => $validated['npwp'],
            'vendor.category' => $validated['category'],
            'vendor.status' => $validated['status'] ?? null,
            'vendor.token' => $validated['token'],
        ]);

        return redirect('/vendor/register3');
    }

    public function showFinalForm(Request $request)
    {
        if (!session()->has('vendor.email')) {
            return redirect('/vendor/register')->withErrors(['error' => 'Silakan mulai dari tahap pertama.']);
        }

        return view('vendor.register3', [
            'category' => session('vendor.category'),
            'status' => session('vendor.status'),
        ]);
    }

    public function submitFinalForm(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:100|unique:users,username',
            'company_name' => 'required|string|max:255',
            'address' => 'required|string',
            'province' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'phone' => 'required|string|max:20',
            'status' => 'nullable|string|max:50',

            // ✅ Validasi PIC langsung ke kolom vendors
            'pic_nama' => 'required|string|max:255',
            'pic_jabatan' => 'required|string|max:255',
            'pic_telepon' => 'required|regex:/^[0-9]{9,15}$/',
            'pic_email' => 'required|email',
        ]);

        $sessionData = session('vendor');
        if (!$sessionData) {
            return redirect('/vendor/register')->withErrors(['error' => 'Data tahap sebelumnya hilang.']);
        }

        DB::beginTransaction();

        try {
            DB::table('users')->insert([
                'username' => $validated['username'],
                'email' => $sessionData['email'],
                'password' => $sessionData['password'],
                'role' => 'vendor',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $vendor = new Vendor();
            $vendor->username = $validated['username'];
            $vendor->company_name = $validated['company_name'];
            $vendor->email = $sessionData['email'];
            $vendor->password = $sessionData['password'];
            $vendor->npwp = $sessionData['npwp'];
            $vendor->category = $sessionData['category'];
            $vendor->status = $validated['status'] ?? $sessionData['status'];
            $vendor->phone = $validated['phone'];
            $vendor->address = $validated['address'];
            $vendor->province = $validated['province'];
            $vendor->city = $validated['city'];
            $vendor->postal_code = $validated['postal_code'];
            $vendor->role = 'vendor';

            // ✅ Simpan data PIC ke kolom dalam tabel vendors
            $vendor->pic_nama = $validated['pic_nama'];
            $vendor->pic_jabatan = $validated['pic_jabatan'];
            $vendor->pic_telepon = $validated['pic_telepon'];
            $vendor->pic_email = $validated['pic_email'];

            $vendor->save();

            DB::table('pre_vendor_registrations')->where('token', $sessionData['token'])->delete();
            session()->forget('vendor');

            session()->flash('status', 'Registrasi berhasil! Akun Anda sedang menunggu validasi admin.');

            DB::commit();
            return redirect('/');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'npwp' => 'nullable|string|max:20',
            'category' => 'required|string|max:255',
        ]);

        $vendor = new Vendor();
        $vendor->company_name = $validated['company_name'];
        $vendor->email = $validated['email'];
        $vendor->password = bcrypt($validated['password']);
        $vendor->phone = $validated['phone'];
        $vendor->address = $validated['address'];
        $vendor->npwp = $validated['npwp'];
        $vendor->category = $validated['category'];
        $vendor->role = 'vendor';
        $vendor->save();

        return response()->json(['message' => 'Vendor registered successfully!'], 201);
    }
}
