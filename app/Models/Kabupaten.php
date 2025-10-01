<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kabupaten extends Model
{
    protected $fillable = ['kode_kabupaten', 'nama_kabupaten', 'kode_provinsi'];

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'kode_provinsi', 'kode_provinsi');
    }

    public function kecamatans()
    {
        return $this->hasMany(Kecamatan::class, 'kode_kabupaten', 'kode_kabupaten');
    }
}
