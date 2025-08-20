<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class CodeGenerator
{
    public static function generate($prefix, $table, $column)
    {
        $tanggal = now()->format('Ymd');
        $counter = 1;

        do {
            $kode = $prefix . '-' . $tanggal . '-' . str_pad($counter, 3, '0', STR_PAD_LEFT);
            $exists = DB::table($table)->where($column, $kode)->exists();
            $counter++;
        } while ($exists);

        return $kode;
    }
}
