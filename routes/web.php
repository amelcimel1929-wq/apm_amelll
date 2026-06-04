<?php

use App\Http\Controllers\GeneratReportController;
use App\Http\Controllers\KategoriPengaduanContoller;
use App\Http\Controllers\LaporanMasukController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\LoginMasyarakatController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\UserPengaduanController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.users.index');
});

// Authentication Masyarakat
Route::post('/login', [LoginMasyarakatController::class, 'authenticate'])->name('login.masyarakat');
Route::post('/register', [LoginMasyarakatController::class, 'register'])->name('register.masyarakat');
Route::post('/logout', [LoginMasyarakatController::class, 'logout'])->name('logout.masyarakat');


Route::middleware(['auth', 'adminpetugas'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/masyarakat', App\Http\Controllers\MasyarakatController::class);
    Route::resource('/pegawai', PegawaiController::class);
    Route::resource('/kategori', KategoriPengaduanContoller::class)->except(['show']);
    Route::get('/profile',[ProfileController::class,'index'])->name('profile.index');
    Route::get('/profile/detail',[ProfileController::class,'detail'])->name('profile.detail');
    Route::put('/profile',[ProfileController::class,'update'])->name('profile.update');
    Route::put('/profile/password',[ProfileController::class,'updatePassword'])->name('profile.updatePassword');
    Route::post('/logoutadmin',[LoginAdminController::class,'signoutAdmin'])->name('logoutadmin');
    Route::get('/laporanmasuk',[LaporanMasukController::class,'index'])->name('laporanmasuk.index');
    Route::get('/laporanmasuk/{id}',[LaporanMasukController::class,'detail'])->name('laporanmasuk.detail');
    Route::put('/laporanmasuk/{id}/status',[LaporanMasukController::class,'updateStatus'])->name('laporanmasuk.updateStatus');
    Route::post('/laporanmasuk/{id}/tanggapan',[TanggapanController::class,'store'])->name('tanggapan.store');
    Route::get('/generatereport',[GeneratReportController::class,'index'])->name('generatereport.index');
    Route::get('/generatereport/periode',[GeneratReportController::class,'periode'])->name('generatereport.periode');
    Route::get('/generatereport/rekap',[GeneratReportController::class,'rekap'])->name('generatereport.rekap');
});
Route::get('/loginadmin', [LoginAdminController::class, 'index'])->name('loginadmin');

Route::resource('/pengaduanku',UserPengaduanController::class);
Route::get('/profileuser',[UserProfileController::class,'index'])->name('profileuser.index');
Route::put('/profileuser',[UserProfileController::class,'update'])->name('profileuser.update');
Route::put('/profileuser/password',[UserProfileController::class,'updatePassword'])->name('profileuser.updatePassword');

//Authentication Admin
Route::post('/autadmin',[LoginAdminController::class,'authadmin']);
