<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Desa;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $prov = Provinsi::create([
            'kode_provinsi' => '31',
            'nama_provinsi' => 'DKI Jakarta'
        ]);

        $kab = Kabupaten::create([
            'kode_kabupaten' => '3171',
            'nama_kabupaten' => 'Jakarta Selatan',
            'kode_provinsi' => $prov->kode_provinsi
        ]);

        $kec = Kecamatan::create([
            'kode_kecamatan' => '317101',
            'nama_kecamatan' => 'Kebayoran Baru',
            'kode_kabupaten' => $kab->kode_kabupaten
        ]);

        Desa::create([
            'kode_desa' => '31710101',
            'nama_desa' => 'Gandaria Utara',
            'kode_kecamatan' => $kec->kode_kecamatan
        ]);
    }
}
