<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PurchaseOrder;

class Invoice extends Model
{
    protected $fillable = [
        'kode_invoice',
        'purchase_order_id',
        'total',
        'tanggal_invoice',
        'status',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
}
