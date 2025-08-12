<?php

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

Route::get('/about/{id}/detail', function($id) {
    return view('pages.detail', [
        'nomer'=>$id
    ]);
});

Route::view('/contact', 'pages.contact');