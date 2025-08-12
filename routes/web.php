<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Bara kuda',
        'umur' => 20,
        'alamat' => 'Indonesia',
    ]);
});


Route::view('/contact','pages.contact');
Route::view('/product','pages.product');