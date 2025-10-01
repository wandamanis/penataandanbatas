<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\PelaporanBatas\Index;
use App\Livewire\PelaporanBatas\Dashboard;
use App\Livewire\PelaporanBatas\Create;
use App\Livewire\PelaporanNamaKode\IndexNama;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

//BATAS DESA
Route::get('dashboard', Dashboard::class)->middleware(['auth', 'verified'])->name('dashboard');
Route::get('pelaporanbatas', Index::class)->middleware(['auth', 'verified'])->name('pelaporanbatas');
Route::get('pelaporanbatas/create', Create::class)->middleware(['auth', 'verified'])->name('createpelaporanbatas');

//NAMA KODE
Route::get('pelaporannama', IndexNama::class)->middleware(['auth', 'verified'])->name('pelaporannama');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
