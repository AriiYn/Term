<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KelolaeventController;
use App\Http\Controllers\PenumpangController;
use App\Http\Controllers\RekapController;
use App\Models\Penumpang;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('layouts.master');
// });

Route::get('/', [MasyarakatController::class, 'index']);



Route::get('/login', [LoginController::class, 'index'])->name('welcome');
Route::post('/logins', [LoginController::class, 'authanticate']);
Route::get('/register', [LoginController::class, 'register'])->name('register');
Route::post('/registers', [LoginController::class, 'store']);





Route::middleware(['auth'])->group(function(){

    Route::get('/Dashboard', function () {return view('officer.master');})->middleware('checkRole:Admin,Petugas');
    Route::get('/laporan', [LaporanController::class, 'layanan']);
    Route::post('/laporans', [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/nataru', 'EventController@indexNataru')->name('event.indexNataru');
    Route::get('/daftar', 'DaftarController@index')->name('bus.index');
    Route::get('/databus', 'DaftarController@index')->name('bus.index');

    Route::resource('/Dashboard', DashboardController::class)->middleware('checkRole:Admin,Petugas');
    Route::resource('dataPetugas', PetugasController::class)->middleware('checkRole:Admin');
    Route::resource('dataLaporan', LaporanController::class)->middleware('checkRole:Petugas');
    Route::resource('berita', BeritaController::class)->middleware('checkRole:Petugas');
    Route::get('/logout', [LoginController::class, 'logout'])->middleware('checkRole:Admin,Petugas')->name('logout');

    Route::get('/Profile', function () {
        return view('profile');
    })->middleware('checkRole:Admin,Petugas');

    //cetakpdf
Route::prefix('bus')->group(function () {
    Route::get('cetak_pdf', [BusController::class, 'cetak_pdf'])->name('cetak-bus');
});
Route::prefix('penumpang')->group(function () {
    Route::get('cetak_pdf', [PenumpangController::class, 'cetak_pdf'])->name('cetak-penumpang');
});
Route::prefix('rekap')->group(function () {
    Route::get('cetak_pdf', [RekapController::class, 'cetak_pdf'])->name('cetak-rekap');
});
Route::prefix('event')->group(function () {
    Route::get('cetak_pdf', [KelolaeventController::class, 'cetak_pdf'])->name('cetak-event');
});

//punya dimas
Route::resource('databus', BusController::class)->middleware('checkRole:Petugas');
Route::resource('datapenumpang', PenumpangController::class)->middleware('checkRole:Petugas');
Route::resource('rekap', RekapController::class)->middleware('checkRole:Petugas');
Route::resource('kelolaevent', KelolaeventController::class);

});

Route::resource('daftar', DaftarController::class);
Route::resource('event', EventController::class);