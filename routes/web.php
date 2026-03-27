<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

Route::get('/',[App\Http\Controllers\FrontendController::class, 'index']);
Route::get('/card/{id_pengaduan}',[App\Http\Controllers\FrontendController::class, 'card']);
Route::get('/daftar_aduan',[App\Http\Controllers\Daftar_masukController::class, 'card']);

Route::prefix('admin')->middleware(['auth', 'admin:administrator,petugas'])->group(function(){
    route::get('/',[App\Http\Controllers\AdminController::class,'index']);
    route::get('/aduan_masuk',[App\Http\Controllers\AduanController::class,'index']);
    route::get('/masyarakat',[App\Http\Controllers\MasyarakatController::class,'index']);
    route::get('/edit_masyarakat/{id}',[App\Http\Controllers\MasyarakatController::class,'edit']);
    route::get('/edit_petugas/{id}',[App\Http\Controllers\PetugasController::class,'edit']);
    route::get('/petugas',[App\Http\Controllers\PetugasController::class,'index']);
    route::get('/print',[App\Http\Controllers\PrintController::class,'index']);
    route::get('/delete_aduan/{id_pengaduan}',[App\Http\Controllers\AduanController::class,'delete_aduan']);
    route::post('/status_aduan/{id_pengaduan}',[App\Http\Controllers\AduanController::class,'status']);
    route::get('/tanggapan/{id_pengaduan}',[App\Http\Controllers\TanggapanController::class,'index']);
    route::post('/tanggapi/{id_pengaduan}',[App\Http\Controllers\TanggapanController::class,'tanggapi']);
    route::post('/update_masyarakat/{id_user}',[App\Http\Controllers\MasyarakatController::class,'update']);
    route::post('/update_petugas/{id_user}',[App\Http\Controllers\PetugasController::class,'update']);
});
Route::post('/pengaduan',[App\Http\Controllers\FrontendController::class,'insert_aduan']);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
