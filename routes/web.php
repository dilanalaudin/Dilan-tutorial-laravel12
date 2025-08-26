<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function (){
    return view('about', [
        'nama' => 'ilham',
        'umur' => '25',
        'alamat' => 'amerisa usara'
    ]);
});


Route::view('/contact','pages.contact');    

//satu controller banyak method
Route::get('/product', [ProdukController::class, 'index']); // read data menampilkan data

Route::get('/product/create', [ProdukController::class, 'create']); // menampilkan halaman form data
Route::post('/product',[ProdukController::class,'store']); // untuk mengelolah data yang telah dikirim dari halaman form data