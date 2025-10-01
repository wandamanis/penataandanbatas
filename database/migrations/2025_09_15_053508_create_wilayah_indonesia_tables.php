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

        Schema::create('provinsis', function(Blueprint $table){
            $table->id();
            $table->string('kode_provinsi', 50)->unique;
            $table->string('nama_provinsi', 50);
            $table->timestamp('created_at')->nullable;
            $table->timestamp('updated_at')->nullable;
        });

        Schema::create('kabupatens', function(Blueprint $table){
            $table->id();
            $table->string('kode_kabupaten', 50)->unique;
            $table->string('nama_kabupaten', 100);
            $table->string('kode_provinsi', 50);
            $table->timestamp('created_at')->nullable;
             $table->timestamp('updated_at')->nullable;

           $table->foreign('kode_provinsi')
              ->references('kode_provinsi')
              ->on('provinsis')
              ->onDelete('cascade');
        });

        Schema::create('kecamatans', function(Blueprint $table){
            $table->id();
            $table->string('kode_kecamatan', 50)->unique;
            $table->string('nama_kecamatan', 100);
            $table->string('kode_kabupaten', 50);
            $table->timestamp('created_at')->nullable;
             $table->timestamp('updated_at')->nullable;

            $table->foreign('kode_kabupaten')
              ->references('kode_kabupaten')
              ->on('kabupatens')
              ->onDelete('cascade');
        });

        Schema::create('desas', function(Blueprint $table){
            $table->id();
            $table->string('kode_desa', 50)->unique;
            $table->string('nama_desa', 100);
            $table->string('kode_kecamatan', 50);
            $table->timestamp('created_at')->nullable;
             $table->timestamp('updated_at')->nullable;

             $table->foreign('kode_kecamatan')
              ->references('kode_kecamatan')
              ->on('kecamatans')
              ->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('desas');
        Schema::dropIfExists('kecamatans');
        Schema::dropIfExists('kabupatens');
        Schema::dropIfExists('provinsis');
    }
};
