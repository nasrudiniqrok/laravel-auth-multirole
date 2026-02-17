<?php

use App\Http\Controllers\BagianController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\UserController;
use App\Models\Pegawai;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/pegawai', function(){
    return view('pegawai');
});

// Route::get('/pegawai/detail/{nama}',function(string $nama){
//     return "Nama pegawai adalah : $nama";
// });

Route::get('/pegawai/detail/{nama?}',function(?string $nama = "kompek cd"){
    return "Nama pegawai adalah : $nama";
});

Route::get('/pegawai/cek_absensi/maret',function(){
    return "Absensi pegawai pada bulan maret";
})->name('cek_absensi');

// Route::get('/test', function(){
//     return redirect()->route('cek_absensi');
// });

Route::fallback(function(){
    return view('404');
});


Route::resource('pegawai', PegawaiController::class);

// Route::get('/truncate', function(){
//     Pegawai::truncate();
// });
Route::resource('bagian', BagianController::class);
Route::resource('users', UserController::class)->middleware('isSupervisor');
Route::post('user-update-role',[UserController::class,'updaterole'])->name('users.update-role');