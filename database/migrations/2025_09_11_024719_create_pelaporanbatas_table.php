<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pelaporanbatas', function (Blueprint $table) {
            $table->id();
            $table->string('pelaporan_id', 225);
            $table->string('kode_desa', 50);
            $table->string('kode_kecamatan', 50);
            $table->string('kode_kabupaten', 50);
            $table->string('kode_provinsi', 50);
            $table->text('peraturan_bupati');
            $table->longtext('file_peraturan_bupati');
            $table->string('data_spasial_digital', 255);
            $table->text('surat_vertek');
            $table->longtext('file_surat_vertek');
            $table->text('surat_pengantar_provinsi');
            $table->longtext('file_surat_pengantar_provinsi');
            $table->string('created_by', 191);
            $table->timestamp('created_at')->default(\DB::raw('CURRENT_TIMESTAMP'));
            $table->string('updated_by', 191);
             $table->timestamp('updated_at')->default(\DB::raw('CURRENT_TIMESTAMP'));
            $table->string('deleted_by', 191);
             $table->timestamp('deleted_at')->default(\DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelaporanbatas');
    }
};
