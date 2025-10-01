<?php

namespace App\Livewire\PelaporanBatas;

use Livewire\Component;
use App\Models\pelaporanbatas;
use Livewire\WithFileUploads;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Provinsi;
use App\Models\Desa;
use Flux\Flux;
use Livewire\WithPagination;


class Index extends Component
{
    use WithPagination;
    public $pelaporan_id;

    public function edit($pelaporan_id){
        $this->dispatch('edit_pelaporan', $pelaporan_id);
    }

    public function render()
    {
        $pelaporanbatas = pelaporanbatas::orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.pelaporan-batas.index', ['pelaporanbatas'=> $pelaporanbatas]);
    }

    public function delete($pelaporan_id){
        $this->pelaporan_id = $pelaporan_id;
        Flux::modal('delete-catatan')->show();
    }

    public function deletePelaporan(){
        pelaporanbatas::findOrFail($this->pelaporan_id)->delete();
        Flux::modal('delete-catatan')->close();
        session()->flash('success', 'pelaporan berhasil dihapus...');
    }
}
