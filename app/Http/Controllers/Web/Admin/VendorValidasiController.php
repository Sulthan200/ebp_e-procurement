<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor\Vendor;
use App\Models\Vendor\VendorDocument;
use App\Models\Vendor\VendorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class VendorValidasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::query();

        // Filter berdasarkan status (pending, approved, rejected)
        if ($request->filled('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('approval_status', $request->status);
        }

        // Search global (nama perusahaan, email, kategori, username)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('category', 'like', "%$search%")
                    ->orWhere('username', 'like', "%$search%");
            });
        }

        $vendors = $query->get();
        return view('admin.validasi.index', compact('vendors'));
    }



    public function disetujui(Request $request)
    {
        $query = Vendor::where('approval_status', 'approved');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('category', 'like', "%$search%")
                    ->orWhere('username', 'like', "%$search%");
            });
        }

        $vendors = $query->get();
        return view('admin.validasi.disetujui', compact('vendors'));
    }


    public function ditolak(Request $request)
    {
        $query = Vendor::where('approval_status', 'rejected');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('category', 'like', "%$search%")
                    ->orWhere('username', 'like', "%$search%");
            });
        }

        $vendors = $query->get();
        return view('admin.validasi.ditolak', compact('vendors'));
    }


    public function setujui($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['approval_status' => 'approved']);

        if (filter_var($vendor->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::send([], [], function ($message) use ($vendor) {
                    $message->to($vendor->email)
                        ->subject('Akun Vendor Disetujui')
                        ->html("
                            <p>Yth. {$vendor->company_name},</p>
                            <p>Selamat! Akun vendor Anda telah <strong>disetujui</strong> oleh admin Sourcent.</p>
                            <p>Anda kini dapat login dan mengikuti tender yang tersedia.</p>
                            <br>
                            <p>Hormat kami,<br><strong>Tim Sourcent</strong></p>
                        ");
                });
            } catch (\Exception $e) {
                logger()->error("Gagal kirim email persetujuan vendor ID {$vendor->id}: " . $e->getMessage());
            }
        }

        return redirect()->back()->with('status', '✅ Vendor berhasil disetujui.');
    }

    public function tolak($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['approval_status' => 'rejected']);

        if (filter_var($vendor->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::send([], [], function ($message) use ($vendor) {
                    $message->to($vendor->email)
                        ->subject('Akun Vendor Ditolak')
                        ->html("
                            <p>Yth. {$vendor->company_name},</p>
                            <p>Mohon maaf, akun vendor Anda telah <strong>ditolak</strong> oleh admin Sourcent.</p>
                            <p>Silakan lengkapi data atau hubungi admin untuk informasi lebih lanjut.</p>
                            <br>
                            <p>Salam hormat,<br><strong>Tim Sourcent</strong></p>
                        ");
                });
            } catch (\Exception $e) {
                logger()->error("Gagal kirim email penolakan vendor ID {$vendor->id}: " . $e->getMessage());
            }
        }

        return redirect()->back()->with('status', '❌ Vendor telah ditolak.');
    }

    public function ubahStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,pending'
        ]);

        $vendor = Vendor::findOrFail($id);
        $vendor->update(['approval_status' => $request->status]);

        if (filter_var($vendor->email, FILTER_VALIDATE_EMAIL)) {
            try {
                if ($request->status === 'approved') {
                    Mail::send([], [], function ($message) use ($vendor) {
                        $message->to($vendor->email)
                            ->subject('Akun Vendor Disetujui')
                            ->html("
                            <p>Yth. {$vendor->company_name},</p>
                            <p>Selamat! Akun vendor Anda telah <strong>disetujui</strong> oleh admin Sourcent.</p>
                            <p>Anda kini dapat login dan mengikuti tender yang tersedia.</p>
                            <br>
                            <p>Hormat kami,<br><strong>Tim Sourcent</strong></p>
                        ");
                    });
                } elseif ($request->status === 'rejected') {
                    Mail::send([], [], function ($message) use ($vendor) {
                        $message->to($vendor->email)
                            ->subject('Akun Vendor Ditolak')
                            ->html("
                            <p>Yth. {$vendor->company_name},</p>
                            <p>Mohon maaf, akun vendor Anda telah <strong>ditolak</strong> oleh admin Sourcent.</p>
                            <p>Silakan lengkapi data atau hubungi admin untuk informasi lebih lanjut.</p>
                            <br>
                            <p>Salam hormat,<br><strong>Tim Sourcent</strong></p>
                        ");
                    });
                }
            } catch (\Exception $e) {
                logger()->error("Gagal kirim email perubahan status vendor ID {$vendor->id}: " . $e->getMessage());
            }
        }

        // ✅ Simpan log ke vendor_logs
        VendorLog::create([
            'vendor_id'    => $vendor->id,
            'action'       => 'status_update',
            'description'  => 'Admin mengubah status menjadi ' . strtoupper($request->status),
            'performed_by' => auth()->user()->name ?? 'admin',
        ]);

        return redirect()->back()->with('success', 'Status vendor berhasil diperbarui ke: ' . $request->status);
    }


    public function detail($id)
    {
        $vendor = Vendor::with(['dokumen', 'logs' => function ($query) {
            $query->latest(); // Urutkan dari terbaru
        }])->findOrFail($id);

        return view('admin.validasi.detail', compact('vendor'));
    }


    public function validasiDokumen(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);
        $dokumen = $vendor->dokumen;

        if (!$dokumen) {
            return redirect()->back()->with('error', 'Vendor belum mengunggah dokumen.');
        }

        if (!isset($request->validasi) || !is_array($request->validasi)) {
            return redirect()->back()->with('error', 'Tidak ada data validasi dikirim.');
        }

        foreach ($request->validasi as $field => $status) {
            if (in_array($status, ['pending', 'valid', 'invalid'])) {
                $dokumen->$field = $status;
            }
        }

        $dokumen->save();

        logger()->info("📎 Dokumen vendor ID {$vendor->id} berhasil divalidasi oleh admin.", [
            'admin_id' => auth()->id(),
            'validasi' => $request->validasi
        ]);

        // ✅ Simpan log ke vendor_logs
        VendorLog::create([
            'vendor_id'    => $vendor->id,
            'action'       => 'validasi_dokumen',
            'description'  => 'Admin memvalidasi dokumen vendor. Status terbaru: ' . json_encode($request->validasi),
            'performed_by' => auth()->user()->name ?? 'admin',
        ]);

        return redirect()->back()->with('success', 'Status validasi dokumen berhasil diperbarui.');
    }


    public function riwayat($id)
    {
        $vendor = Vendor::with(['penawaran.tender'])->findOrFail($id);
        return view('admin.validasi.riwayat', compact('vendor'));
    }

    public function exportRiwayatPdf($id)
    {
        $vendor = Vendor::with(['penawaran.tender'])->findOrFail($id);
        $pdf = Pdf::loadView('admin.validasi.riwayat_pdf', compact('vendor'));
        return $pdf->download('riwayat_vendor_' . $vendor->company_name . '.pdf');
    }

    public function exportPdf($id)
    {
        $vendor = Vendor::with(['penawaran.tender'])->findOrFail($id);

        if ($vendor->penawaran->isEmpty()) {
            return redirect()->back()->with('error', 'Vendor ini belum mengikuti tender apapun.');
        }

        $pdf = Pdf::loadView('admin.validasi.riwayat_pdf', [
            'vendor' => $vendor,
            'penawarans' => $vendor->penawaran
        ]);

        $namaFile = 'riwayat_vendor_' . str_replace(' ', '_', strtolower($vendor->company_name)) . '.pdf';
        return $pdf->download($namaFile);
    }

    // ✅ Tambahan Task 9: Admin Edit Dokumen Vendor
    public function editDokumen($id)
    {
        $vendor = Vendor::with('dokumen')->findOrFail($id);
        return view('admin.validasi.edit_dokumen', compact('vendor'));
    }

    public function updateDokumen(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);
        $dokumen = $vendor->dokumen ?? new VendorDocument(['vendor_id' => $vendor->id]);

        $validated = $request->validate([
            'siup'             => 'nullable|file|mimes:pdf|max:2048',
            'tdp'              => 'nullable|file|mimes:pdf|max:2048',
            'akta_perusahaan'  => 'nullable|file|mimes:pdf|max:2048',
            'domisili'         => 'nullable|file|mimes:pdf|max:2048',
            'lainnya'          => 'nullable|file|mimes:pdf|max:2048',
            'npwp_file'        => 'nullable|file|mimes:pdf|max:2048',
        ]);

        foreach ($validated as $field => $file) {
            if ($request->hasFile($field)) {
                if (!empty($dokumen->$field)) {
                    Storage::disk('public')->delete($dokumen->$field);
                }

                $path = $request->file($field)->store("dokumen/{$vendor->id}", 'public');
                $dokumen->$field = $path;

                $statusField = $field . '_status';
                if (in_array($statusField, [
                    'npwp_status',
                    'siup_status',
                    'tdp_status',
                    'akta_perusahaan_status',
                    'domisili_status',
                    'lainnya_status'
                ])) {
                    $dokumen->$statusField = 'pending';
                }
            }
        }

        $dokumen->vendor_id = $vendor->id;
        $dokumen->save();

        return back()->with('success', 'Dokumen berhasil diperbarui oleh admin.');
    }
    public function logAktivitas()
    {
        $logs = VendorLog::with('vendor')->latest()->paginate(20);
        return view('admin.validasi.log', compact('logs'));
    }
    public function exportLogPdf()
    {
        $logs = VendorLog::with('vendor')->latest()->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.validasi.log_pdf', compact('logs'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('log_aktivitas_vendor.pdf');
    }
}
