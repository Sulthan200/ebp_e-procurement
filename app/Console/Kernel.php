<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

use App\Models\Tender;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotifikasiTenderGagal;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // 🔁 Otomatis ubah status tender menjadi gagal jika tidak ada penawaran diterima
        $schedule->call(function () {
            Log::info("⏰ Menjalankan pengecekan tender gagal...");

            $tenders = Tender::where('status', 'dibuka')
                ->whereDate('batas_akhir', '<=', now())
                ->get();

            foreach ($tenders as $tender) {
                $hasAccepted = $tender->penawaran()->where('status', 'diterima')->exists();

                if (!$hasAccepted) {
                    $vendors = $tender->penawaran()->with('vendor')->get()->pluck('vendor')->unique('id');

                    foreach ($vendors as $vendor) {
                        if ($vendor && $vendor->email) {
                            Mail::to($vendor->email)->send(new NotifikasiTenderGagal($tender, $vendor));
                            Log::info("📧 Email dikirim ke vendor: {$vendor->email}");
                        }
                    }

                    $tender->status = 'gagal';
                    $tender->is_archived = true;
                    $tender->save();

                    Log::info("❌ Tender #{$tender->id} dinyatakan gagal & diarsipkan.");
                } else {
                    Log::info("✅ Tender #{$tender->id} memiliki penawaran diterima. Tidak diubah.");
                }
            }
        })->everyMinute(); // ⏰ sementara diganti agar mudah dites manual
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
