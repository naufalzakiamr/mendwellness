<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class YogyakartaLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Pastikan DI Yogyakarta ada di database
        $yogyaProvinsi = DB::table('ref_provinsi')->where('name', 'DI Yogyakarta')->first();
        
        if (!$yogyaProvinsi) {
            DB::table('ref_provinsi')->insert([
                'id' => 5,
                'name' => 'DI Yogyakarta'
            ]);
        }

        // Pastikan kota/kabupaten di Yogyakarta ada
        $yogyaKota = [
            ['id' => 51, 'provinsi_id' => 5, 'is_city' => 1, 'name' => 'Yogyakarta'],
            ['id' => 52, 'provinsi_id' => 5, 'is_city' => 0, 'name' => 'Bantul'],
            ['id' => 53, 'provinsi_id' => 5, 'is_city' => 0, 'name' => 'Gunungkidul'],
            ['id' => 54, 'provinsi_id' => 5, 'is_city' => 0, 'name' => 'Kulon Progo'],
            ['id' => 55, 'provinsi_id' => 5, 'is_city' => 0, 'name' => 'Sleman'],
        ];

        foreach ($yogyaKota as $kota) {
            $existing = DB::table('ref_kota')->where('id', $kota['id'])->first();
            if (!$existing) {
                DB::table('ref_kota')->insert($kota);
            }
        }
    }
}