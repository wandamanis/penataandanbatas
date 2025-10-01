<?php

namespace App\Livewire\PelaporanBatas;

use Livewire\Component;
use Flux\flux;
use Livewire\WithFileUploads;
use App\Models\pelaporanbatas;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Provinsi;
use App\Models\Desa;
use Illuminate\Support\Str;

class Create extends Component

{
    use WithFileUploads;

    public $selectedProvinsi = null;
    public $selectedKabupaten = null;
    public $selectedKecamatan = null;
    public $selectedDesa = null;

    public $provinsis = [];
    public $kabupatens = [];
    public $kecamatans = [];
    public $desas = [];

    public $judul_laporan;
    public $tanggal_laporan;

    public function mount()
    {
        $this->provinsis = Provinsi::orderBy('id', 'asc')->get();
    }

    public function updatedSelectedProvinsi($kode_provinsi)
    {
        $this->selectedKabupaten = null;
        if($kode_provinsi){
            $this->kabupatens = Kabupaten::where('kode_provinsi', $kode_provinsi)->get();
        }else{
            $this->kabupatens = [];
            $this->kecamatans = [];
            $this->desas = [];
        }
    }

    public function updatedSelectedKabupaten($kode_kabupaten)
    {
        $this->selectedKecamatan = null;
        if($kode_kabupaten){
            $this->kecamatans = Kecamatan::where('kode_kabupaten', $kode_kabupaten)->get();

        }else{
            $this->kecamatans = [];
            $this->desas = [];

        }
    }

    public function updatedSelectedKecamatan($kode_kecamatan)
    {
        $this->selectedDesa = null;
        if($kode_kecamatan){
            $this->desas = Desa::where('kode_kecamatan', $kode_kecamatan)->get();
        }else{
            $this->desas = [];
        }
    }


    public function save(){
        $this->validate();
        pelaporanbatas::create([
            'pelaporan_id' => Str::random(60),
            'kode_desa' => $this->kode_desa,
            'kode_kecamatan' => $this->kode_kecamatan,
            'kode_kabupaten'  => $this->kode_kabupaten,
            'kode_provinsi'  => $this->kode_provinsi,
            'peraturan_bupati'  => $this->peraturan_bupati,
            'file_peraturan_bupati' => $this->file_peraturan_bupati,
            'data_spasial_digital'  => $this->data_spasial_digital,
            'surat_vertek'  => $this->surat_vertek,
            'file_surat_vertek'  => $this->file_surat_vertek,
            'surat_pengantar_provinsi'  => $this->surat_pengantar_provinsi,
            'file_surat_pengantar_provinsi'  => $this->file_pengantar_provinsi,
            'created_by'  => auth()->id(),
            'created_at'  => $this->surat_pengantar_provinsi,
        ]);
        $this->dispatch('pelaporanbatasCreated');
        Flux::modal('create-pelaporanbatas')->close();
        session()->flash('success', 'Pelaporan ditambah...');

        $this->redirectRoute('pelaporanbatas', navigate:true);
    }

    public function render()
    {
        return view('livewire.pelaporan-batas.create');
    }

}
