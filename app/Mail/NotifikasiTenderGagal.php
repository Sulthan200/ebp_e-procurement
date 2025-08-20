<?php

namespace App\Mail;

use App\Models\Tender;
use App\Models\Vendor\Vendor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifikasiTenderGagal extends Mailable
{
    use Queueable, SerializesModels;

    public $tender;
    public $vendor;

    /**
     * Create a new message instance.
     */
    public function __construct(Tender $tender, Vendor $vendor)
    {
        $this->tender = $tender;
        $this->vendor = $vendor;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Informasi: Tender Gagal')
                    ->view('emails.tender-gagal');
    }
}
