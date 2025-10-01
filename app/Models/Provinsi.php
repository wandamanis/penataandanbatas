<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Provinsi extends Model
{
    protected $fillable = ['kode_provinsi', 'nama_provinsi'];
    protected $primaryKey = 'kode_provinsi';

    public function kabupatens()
    {
        return $this->hasMany(Kabupaten::class, 'kode_provinsi', 'kode_provinsi');
    }

   public function kecamatans()
    {
        return $this->hasManyThrough(Kecamatan::class, Kabupaten::class, 'kode_provinsi', 'kode_kabupaten', 'kode_provinsi', 'kode_kabupaten');
    }

    public function desas()
    {
        return $this->hasManyThrough(Desa::class, Kecamatan::class, 'kode_kabupaten', 'kode_kecamatan', 'kode_provinsi', 'kode_kecamatan');
    }
}
