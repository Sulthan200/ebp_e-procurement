<?php

namespace App\Models\Vendor;

use Illuminate\Database\Eloquent\Model;
use App\Models\Vendor\Vendor;

class VendorLog extends Model
{
    protected $fillable = [
        'vendor_id',
        'action',
        'description',
        'performed_by',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
