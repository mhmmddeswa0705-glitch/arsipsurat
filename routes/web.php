<?php

use Illuminate\Support\Facades\Route;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;

/*
|--------------------------------------------------------------------------
| Dashboard (Halaman Depan)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $countMasuk = SuratMasuk::count();
    $countKeluar = SuratKeluar::count();

    $tableMasuk = (new SuratMasuk)->getTable();
    $tableKeluar = (new SuratKeluar)->getTable();

    $recentMasuk = SuratMasuk::orderBy("{$tableMasuk}.tanggal_terima",'desc')->limit(5)->get();
    $tableKeluar = (new SuratKeluar)->getTable();
    $recentKeluar = SuratKeluar::orderBy("{$tableKeluar}.tanggal_surat",'desc')->limit(5)->get();

    return view('dashboard', compact('countMasuk','countKeluar','recentMasuk','recentKeluar'));
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Auth (Login, Register, Logout)
|--------------------------------------------------------------------------
*/
Auth::routes();

/*
|--------------------------------------------------------------------------
| Arsip Surat (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::resource('surat-masuk', SuratMasukController::class);
    Route::resource('surat-keluar', SuratKeluarController::class);
});
