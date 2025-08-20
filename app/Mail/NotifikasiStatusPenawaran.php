<?php

namespace App\Mail;

use App\Models\Penawaran;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifikasiStatusPenawaran extends Mailable
{
    use Queueable, SerializesModels;

    public $penawaran;

    /**
     * Create a new message instance.
     */
    public function __construct(Penawaran $penawaran)
    {
        $this->penawaran = $penawaran;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Status Penawaran Anda Telah Diperbarui')
                    ->view('vendor.penawaran.status'); // View bisa disesuaikan sesuai lokasi Anda
    }
}
