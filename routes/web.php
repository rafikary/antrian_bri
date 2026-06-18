<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\LaporanController;


Route::get('/login', [AuthController::class,'index'])->name('login');
Route::post('/login', [AuthController::class,'post'])->name('login');
Route::get('/antrian', [AntrianController::class,'display'])->name('get-antrian');
Route::post('/antrian', [AntrianController::class,'displayPost'])->name('get-antrian');
Route::get('/antrian/create', [AntrianController::class,'displayCreate'])->name('get-antrian-display');
Route::get('/sse-antrian/{id}',[AntrianController::class,'sseAntrian'])->name('sse-antrian');
Route::get('/', [HomeController::class,'home']);

Route::middleware(['auth'])->group(function () {
    Route::get('/logout', [AuthController::class,'logout'])->name('logout');
    
    Route::get('/dashboard', [HomeController::class,'dashboard'])->name('dashboard');
    Route::resource('/cabang',CabangController::class);
    Route::resource('/akun',AkunController::class);

    Route::get('/call-antrian', [AntrianController::class,'callAntrian'])->name('call-antrian');
    Route::post('/call-antrian', [AntrianController::class,'callAntrianPost'])->name('call-antrian');
    Route::post('/recall-antrian', [AntrianController::class,'recallAntrianPost'])->name('recall-antrian');


    Route::get('/laporan', [HomeController::class,'laporan'])->name('laporan');

    Route::resource('info', InfoController::class);

    Route::get('/ubahpassword', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/ubahpassword', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

});
