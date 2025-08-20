<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tender;
use App\Models\Vendor\Vendor;
use App\Models\PurchaseOrder;
use App\Models\Admin\EvaluasiPenawaran;

class Penawaran extends Model
{
    protected $table = 'penawaran';

    protected $fillable = [
        'kode_penawaran',
        'vendor_id',
        'tender_id',
        'dokumen_administrasi',
        'dokumen_teknis',
        'dokumen_harga',
        'nilai_teknis',
        'nilai_harga',
        'total_nilai',
        'catatan',
        'status',
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function purchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class);
    }

    public function evaluasi()
    {
        return $this->hasOne(EvaluasiPenawaran::class, 'penawaran_id');
    }

    public function invoice()
    {
        return $this->hasOneThrough(
            \App\Models\Invoice::class,
            PurchaseOrder::class,
            'penawaran_id',
            'purchase_order_id',
            'id',
            'id'
        );
    }
}
