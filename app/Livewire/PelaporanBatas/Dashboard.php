<?php

namespace App\Livewire\PelaporanBatas;

use Livewire\Component;
use App\Models\pelaporanbatas;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Provinsi;
use App\Models\Desa;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public $newAccounts = 234;
    public $totalExpenses = 71;
    public $companyValue = 1450000;
    public $newEmployees = 34;

    public $income = 5456;
    public $expenses = 4764;
    public $spendings = 1500000;
    public $totals = 31564;

    public function render()
    {


        $dataTabel = DB::table('provinsis as p')
                    ->select(
                        'p.kode_provinsi',
                        'p.nama_provinsi',
                    DB::raw("(SELECT COUNT(*) FROM kabupatens k WHERE k.nama_kabupaten LIKE 'Kabupaten%' AND k.kode_provinsi = p.kode_provinsi) as kabupaten_count"),
                    DB::raw("(SELECT COUNT(*) FROM kabupatens k WHERE k.nama_kabupaten LIKE 'Kota%' AND k.kode_provinsi = p.kode_provinsi) as kota_count"),
                    DB::raw('(SELECT COUNT(*)
                            FROM kecamatans kc
                            JOIN kabupatens k2 ON kc.kode_kabupaten = k2.kode_kabupaten
                            WHERE k2.kode_provinsi = p.kode_provinsi) as kecamatan_count'),
                    DB::raw('(SELECT COUNT(*)
                            FROM desas d
                            JOIN kecamatans kc2 ON d.kode_kecamatan = kc2.kode_kecamatan
                            JOIN kabupatens k3 ON kc2.kode_kabupaten = k3.kode_kabupaten
                            WHERE k3.kode_provinsi = p.kode_provinsi) as desa_count')
                    )->orderBy('p.kode_provinsi', 'asc')->get();

        $totalProvinsi = Provinsi::count();
        $totalKabupaten = Kabupaten::where('nama_kabupaten', 'LIKE', 'Kabupaten%')->count();
        $totalKota = Kabupaten::where('nama_kabupaten', 'LIKE', 'Kota%')->count();
        $totalKecamatan = Kecamatan::count();
        $totalDesa = Desa::count();
        return view('livewire.pelaporan-batas.dashboard', compact('dataTabel','totalProvinsi', 'totalKabupaten', 'totalKecamatan', 'totalDesa', 'totalKota'));
    }
}
