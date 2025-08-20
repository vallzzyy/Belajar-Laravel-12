<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'=>'Muhammad Vallen',
        'umur'=>17,
        'alamat'=>'Candi',
    ]);
});

Route::view('/contact','pages.contact');

// satu controller bisa menggunakan banyak method 
Route::get('/product',[ProdukController::class,'index']); // read data atau menampilkan data

Route::get('/product/create',[ProdukController::class,'create']); // menampilkan halaman form data
Route::post('/product',[ProdukController::class,'store']); // untuk mengelola data yang telah dikirim dari form data
Route::get('/product/{id}',[ProdukController::class,'show']); // untuk menampilkan halaman detail data

Route::get('/product/{id}/edit', [ProdukController::class, 'edit']);
Route::put('/product/{id}', [ProdukController::class, 'update']);

Route::delete('/product/{id}',[ProdukController::class,'destroy']);