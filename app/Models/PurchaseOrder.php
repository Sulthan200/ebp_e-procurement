<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Penawaran;
use App\Models\Invoice;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'penawaran_id',
        'kode_po',
        'tanggal_terbit',
        'file_po',
        'total',
        'deskripsi',
    ];

    public function penawaran()
    {
        return $this->belongsTo(Penawaran::class);
    }
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
