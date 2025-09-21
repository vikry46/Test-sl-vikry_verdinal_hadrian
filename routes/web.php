<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AbsenController;
use App\Http\Controllers\GajiController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/coba', function () {
    return "test";
});

Route::get('/jabatan', [JabatanController::class, 'index']);
Route::get('/jabatan/create', [JabatanController::class, 'create']);
Route::post('/jabatan/store', [JabatanController::class, 'store']);
Route::get('/jabatan/edit/{id}', [JabatanController::class, 'edit']);
Route::post('/jabatan/update/{id}', [JabatanController::class, 'update']);
Route::delete('/jabatan/delete/{id}', [JabatanController::class, 'destroy']);

Route::get('/departemen', [DepartemenController::class, 'index'])->name('departemen.index');
Route::get('/departemen/create', [DepartemenController::class, 'create'])->name('departemen.create');
Route::post('/departemen/store', [DepartemenController::class, 'store'])->name('departemen.store');
Route::get('/departemen/edit/{uuid}', [DepartemenController::class, 'edit'])->name('departemen.edit');
Route::put('/departemen/update/{uuid}', [DepartemenController::class, 'update'])->name('departemen.update');
Route::delete('/departemen/delete/{uuid}', [DepartemenController::class, 'destroy'])->name('departemen.destroy');

Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
Route::get('/pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
Route::post('/pegawai/store', [PegawaiController::class, 'store'])->name('pegawai.store');
Route::get('/pegawai/edit/{uuid}', [PegawaiController::class, 'edit'])->name('pegawai.edit');
Route::put('/pegawai/update/{uuid}', [PegawaiController::class, 'update'])->name('pegawai.update');
Route::delete('/pegawai/delete/{uuid}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

Route::get('/absensi', [AbsenController::class, 'index'])->name('absensi.index');
Route::post('/absensi/mulai', [AbsenController::class, 'mulai'])->name('absensi.mulai');
Route::post('/absensi/selesai', [AbsenController::class, 'selesai'])->name('absensi.selesai');
Route::delete('/absensi/{id}', [AbsenController::class, 'destroy'])->name('absensi.destroy');


Route::get('/gaji', [GajiController::class, 'index'])->name('gaji.index');
Route::get('/gaji/create', [GajiController::class, 'create'])->name('gaji.create');
Route::post('/gaji/store', [GajiController::class, 'store'])->name('gaji.store');
Route::get('/gaji/edit/{uuid}', [GajiController::class, 'edit'])->name('gaji.edit');
Route::put('/gaji/update/{uuid}', [GajiController::class, 'update'])->name('gaji.update');
Route::delete('/gaji/delete/{uuid}', [GajiController::class, 'destroy'])->name('gaji.destroy');