<?php

use Illuminate\Support\Facades\Route;
use App\Models\Berita;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\BeritaController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/profile', function () {
    return view('profile',[
        "title" => "Profile",
        "name" => "wayan rakha",
        "nim" => "13242520048",
        "prodi" => "teknologi informasi",
        "gambar" => "rakha2.jpg",

    ]);
});

Route::get('/contact', function () {
    return view('contact',[
        "title" => "Contact",
    ]);
});


Route::get('/berita', [BeritaController::class, 'tampilBerita']);

Route::get('/berita/{slug}', [BeritaController::class, 'getBerita']);


Route::get('/home', function () {
    return view('home',[
        "title" => "Home",
    ]);
});

Route::get('/mahasiswa', [MahasiswaController::class,'index'])->name('mahasiswa');
Route::get('/tambahmahasiswa', [MahasiswaController::class,'tambahmahasiswa'])->name('tambahmahasiswa');
Route::post('/insertmahasiswa', [MahasiswaController::class,'insertmahasiswa'])->name('insertmahasiswa');
Route::get('/tampildata/{id}', [MahasiswaController::class,'getMahasiswa'])->name('tampildata');
Route::post('/editdata/{id}', [MahasiswaController::class,'editdata'])->name('editdata');
Route::get('/hapusdata/{id}', [MahasiswaController::class,'hapusdata'])->name('hapusdata');
