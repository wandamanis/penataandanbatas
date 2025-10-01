<?php

namespace App\Livewire\PelaporanNamaKode;

use Livewire\Component;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Provinsi;
use App\Models\Desa;
use Illuminate\Support\Facades\DB;

class IndexNama extends Component
{
    public function render()
    {

         $wilayah = DB::table('provinsis as p')
            ->join('kabupatens as k', 'k.kode_provinsi', '=', 'p.kode_provinsi')
            ->join('kecamatans as ke', 'ke.kode_kabupaten', '=', 'k.kode_kabupaten')
            ->join('desas as d', 'd.kode_kecamatan', '=', 'ke.kode_kecamatan')
            ->select(
                'p.kode_provinsi',
                'p.nama_provinsi',
                'k.nama_kabupaten',
                'ke.nama_kecamatan',
                'd.nama_desa'
            )
            ->orderBy('p.kode_provinsi', 'asc')
            ->paginate(20);

        return view('livewire.pelaporan-nama-kode.indexNama', compact('wilayah'));
    }
}
