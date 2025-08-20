<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor\Vendor;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Vendor::create([
                'username' => 'vendoruser' . $i,
                'company_name' => 'PT Vendor ' . $i,
                'email' => 'vendor' . $i . '@example.com',
                'password' => bcrypt('password'), // default password: password
                'phone' => '08123456789' . $i,
                'address' => 'Alamat Vendor ' . $i,
                'npwp' => '123456789012345' . $i,
                'category' => 'Perorangan',
                'status' => 'Pusat',
                'role' => 'vendor',
                'approval_status' => 'pending', // bisa kamu ubah ke 'approved' / 'rejected' jika ingin cek juga
            ]);
        }
    }
}
