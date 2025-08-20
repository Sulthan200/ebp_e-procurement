<?php

namespace App\Http\Controllers\Web\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor\VendorDocument;
use App\Models\Vendor\VendorLog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class DokumenController extends Controller
{
    public function edit()
    {
        $vendor = auth('vendor')->user();

        // ✅ Cek apakah belum ada dokumen, lalu buat baris dengan status invalid
        $dokumen = $vendor->dokumen;
        if (!$dokumen) {
            $dokumen = VendorDocument::create([
                'vendor_id'               => $vendor->id,
                'npwp_status'        => 'invalid',
                'siup_status'             => 'invalid',
                'tdp_status'              => 'invalid',
                'akta_perusahaan_status'  => 'invalid',
                'domisili_status'         => 'invalid',
                'lainnya_status'          => 'invalid',
            ]);
        }

        return view('vendor.dokumen.edit', compact('vendor', 'dokumen'));
    }

    public function update(Request $request)
    {
        $vendor = auth('vendor')->user();

        $validated = $request->validate([
            'siup'             => 'nullable|file|mimes:pdf|max:2048',
            'tdp'              => 'nullable|file|mimes:pdf|max:2048',
            'akta_perusahaan'  => 'nullable|file|mimes:pdf|max:2048',
            'domisili'         => 'nullable|file|mimes:pdf|max:2048',
            'lainnya'          => 'nullable|file|mimes:pdf|max:2048',
            'npwp_file'        => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $dokumen = VendorDocument::firstOrNew(['vendor_id' => $vendor->id]);
        $updatedFields = [];

        foreach ($validated as $field => $file) {
            if ($request->hasFile($field)) {
                // Hapus file lama jika ada
                if (!empty($dokumen->$field) && file_exists(public_path($dokumen->$field))) {
                    unlink(public_path($dokumen->$field));
                }

                // Simpan file ke folder public/dokumen/{vendor_id}
                $folder = 'dokumenlegalitas/' . $vendor->id;
                $filename = $field . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path($folder), $filename);

                // Simpan path relatif ke DB (misal: dokumen/2/siup_1720001231.pdf)
                $dokumen->$field = $folder . '/' . $filename;

                // Set status ke pending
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

                $updatedFields[] = $field;
            }
        }

        $dokumen->vendor_id = $vendor->id;
        $dokumen->save();

        // ✅ Logging jika ada update
        if (!empty($updatedFields)) {
            logger()->info("📝 Vendor {$vendor->company_name} memperbarui dokumen dan menunggu validasi ulang.", [
                'vendor_id' => $vendor->id,
                'updated_fields' => $updatedFields
            ]);

            VendorLog::create([
                'vendor_id'    => $vendor->id,
                'action'       => 'dokumen_upload',
                'description'  => 'Vendor mengunggah/memperbarui dokumen: ' . implode(', ', $updatedFields),
                'performed_by' => $vendor->company_name ?? 'vendor'
            ]);

            // ✅ Kirim email notifikasi
            try {
                $adminEmail = 'dimasputraperdana294@gmail.com';
                $daftarDokumen = implode(', ', array_map(function ($field) {
                    return strtoupper(str_replace('_', ' ', $field));
                }, $updatedFields));

                Mail::send([], [], function ($message) use ($vendor, $adminEmail, $daftarDokumen) {
                    $message->to($adminEmail)
                        ->subject('📢 Vendor Mengunggah Dokumen Baru')
                        ->html("
                        <p>Yth. Admin,</p>
                        <p>Vendor <strong>{$vendor->company_name}</strong> telah memperbarui dokumen sebagai berikut:</p>
                        <ul>
                            <li>{$daftarDokumen}</li>
                        </ul>
                        <p>Silakan segera lakukan validasi pada sistem Sourcent.</p>
                        <br>
                        <p>Salam,<br><strong>Sourcent System</strong></p>
                    ");
                });
            } catch (\Exception $e) {
                logger()->error('Gagal mengirim notifikasi email ke admin: ' . $e->getMessage());
            }
        }
        return back()->with('success', 'Dokumen berhasil diperbarui. Admin akan melakukan validasi ulang.');
    }
}
