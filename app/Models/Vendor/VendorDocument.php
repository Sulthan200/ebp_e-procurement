<?php

namespace App\Models\Vendor;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vendor\Vendor;

class VendorDocument extends Model
{
    use HasFactory;

    protected $table = 'vendor_documents';

    protected $fillable = [
        'vendor_id',
        'siup',
        'tdp',
        'akta_perusahaan',
        'domisili',
        'lainnya',
        'npwp_file',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
