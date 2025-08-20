<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aanwijzing;
use App\Models\Tender;
use App\Models\Vendor\Vendor;
use App\Models\AanwijzingKehadiran;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;


class AanwijzingAdminController extends Controller
{
    /**
     * Tampilkan daftar semua Aanwijzing.
     */
    public function index(Request $request)
    {
        // Jika ingin pagination: gunakan paginate(10) dan di view panggil links()
        $aanwijzings = Aanwijzing::with('tender')
            ->orderBy('tanggal', 'desc')
            ->get();
        return view('admin.aanwijzing.index', compact('aanwijzings'));
    }

    /**
     * Tampilkan form buat Aanwijzing baru.
     */
    public function create()
    {
        // Hanya tender yang status "dibuka" yang bisa dijadwalkan Aanwijzing
        $tenders = Tender::where('status', 'dibuka')->get();
        return view('admin.aanwijzing.create', compact('tenders'));
    }

    /**
     * Simpan Aanwijzing baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'tanggal'   => 'required|date|after_or_equal:now',
            'tempat'    => 'required|string|max:255',
            'catatan'   => 'nullable|string',
        ]);

        $aanwijzing = Aanwijzing::create([
            'tender_id' => $request->tender_id,
            'tanggal'   => Carbon::parse($request->tanggal),
            'tempat'    => $request->tempat,
            'catatan'   => $request->catatan,
        ]);

        // ✅ Kirim notifikasi ke semua vendor yang sudah disetujui
        $vendors = Vendor::where('approval_status', 'approved')->get();

        foreach ($vendors as $vendor) {
            if (filter_var($vendor->email, FILTER_VALIDATE_EMAIL)) {
                try {
                    Mail::send([], [], function ($message) use ($vendor, $aanwijzing) {
                        $message->to($vendor->email)
                            ->subject('📢 Undangan Aanwijzing Tender')
                            ->html("
                            <p>Yth. {$vendor->company_name},</p>
                            <p>Anda diundang mengikuti sesi <strong>Aanwijzing</strong> terkait tender <strong>{$aanwijzing->tender->judul}</strong>.</p>
                            <p><strong>Tanggal:</strong> {$aanwijzing->tanggal->format('d-m-Y H:i')}<br>
                            <strong>Tempat:</strong> {$aanwijzing->tempat}</p>
                            <br>
                            <p>Salam,<br><strong>Tim Sourcent</strong></p>
                        ");
                    });
                } catch (\Exception $e) {
                    logger()->error("Gagal kirim email aanwijzing ke vendor ID {$vendor->id}: " . $e->getMessage());
                }
            }
        }

        return redirect()->route('admin.aanwijzing.index')
            ->with('success', 'Aanwijzing berhasil dibuat dan notifikasi telah dikirim.');
    }


    /**
     * Tampilkan detail sebuah Aanwijzing, termasuk list kehadiran vendor.
     */
    public function show($id)
    {
        $aanwijzing = Aanwijzing::with(['tender', 'kehadiran.vendor'])->findOrFail($id);
        // Untuk dropdown daftar vendor yang belum hadir
        $vendors = Vendor::all();
        return view('admin.aanwijzing.show', compact('aanwijzing', 'vendors'));
    }

    /**
     * Tampilkan form edit Aanwijzing.
     */
    public function edit($id)
    {
        $aanwijzing = Aanwijzing::findOrFail($id);
        $tenders = Tender::where('status', 'dibuka')
            ->orWhere('id', $aanwijzing->tender_id)
            ->get();
        return view('admin.aanwijzing.edit', compact('aanwijzing', 'tenders'));
    }

    /**
     * Update data Aanwijzing.
     */
    public function update(Request $request, $id)
    {
        $aanwijzing = Aanwijzing::findOrFail($id);

        $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'tanggal'   => 'required|date|after_or_equal:now',
            'tempat'    => 'required|string|max:255',
            'catatan'   => 'nullable|string',
        ]);

        $aanwijzing->update([
            'tender_id' => $request->tender_id,
            'tanggal'   => Carbon::parse($request->tanggal),
            'tempat'    => $request->tempat,
            'catatan'   => $request->catatan,
        ]);

        return redirect()->route('admin.aanwijzing.index')
            ->with('success', 'Aanwijzing berhasil diperbarui.');
    }

    /**
     * Hapus Aanwijzing.
     */
    public function destroy($id)
    {
        $aanwijzing = Aanwijzing::findOrFail($id);
        $aanwijzing->delete();
        return redirect()->route('admin.aanwijzing.index')
            ->with('success', 'Aanwijzing berhasil dihapus.');
    }

    /**
     * Tandai atau batalkan kehadiran vendor di sebuah Aanwijzing.
     */
    public function markKehadiran(Request $request, $id)
    {
        $aanwijzing = Aanwijzing::findOrFail($id);

        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
        ]);

        if ($request->input('_action') === 'cancel') {
            // Hapus record kehadiran
            AanwijzingKehadiran::where('aanwijzing_id', $aanwijzing->id)
                ->where('vendor_id', $request->vendor_id)
                ->delete();
            return redirect()->route('admin.aanwijzing.show', $aanwijzing->id)
                ->with('success', 'Kehadiran vendor dibatalkan.');
        }

        // Catat hadir jika belum ada
        $exists = AanwijzingKehadiran::where('aanwijzing_id', $aanwijzing->id)
            ->where('vendor_id', $request->vendor_id)
            ->exists();
        if (!$exists) {
            AanwijzingKehadiran::create([
                'aanwijzing_id' => $aanwijzing->id,
                'vendor_id'     => $request->vendor_id,
            ]);
        }
        return redirect()->route('admin.aanwijzing.show', $aanwijzing->id)
            ->with('success', 'Kehadiran vendor dicatat.');
    }
}
