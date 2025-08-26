<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produk;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index() {
        $toko = [
            'nama_toko' => 'Market',
            'alamat' => 'Jalanan No. 27',
            'type' => 'ruko'
        ];

        $produk = produk::get();
        // $queryBuilder = DB::table('tb_produk')->get();
        return view('pages.produk.show',[
            'data_toko'=>$toko,
            'data_produk'=>$produk,
        ]);
    }
    public function create() {
        return view('pages.produk.add');
    }

    public function store(){
        dd(Request()->nama_produk);
    }
}

