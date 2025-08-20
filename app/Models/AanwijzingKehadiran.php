<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vendor\Vendor;
use App\Models\Aanwijzing;

class AanwijzingKehadiran extends Model
{
    use HasFactory;

    protected $table = 'aanwijzing_kehadiran';

    protected $fillable = [
        'aanwijzing_id',
        'vendor_id',
        'hadir',
    ];

    /**
     * Relasi ke Aanwijzing
     */
    public function aanwijzing()
    {
        return $this->belongsTo(Aanwijzing::class);
    }

    /**
     * Relasi ke Vendor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
