<?php

namespace App\Mail;

use App\Models\Penawaran;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifikasiPenawaranMasuk extends Mailable
{
    use Queueable, SerializesModels;

    public $penawaran;

    public function __construct(Penawaran $penawaran)
    {
        $this->penawaran = $penawaran;
    }

    public function build()
    {
        return $this->subject('📥 Penawaran Baru Telah Dikirim')
                    ->view('vendor.penawaran.notifyadmin');
    }
}
