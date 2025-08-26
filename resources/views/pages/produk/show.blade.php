@extends('layouts.master')

@section('konten')
<h1>Daftar Produk Kami..</h1>
<hr>  
<a href="/product/create" type="button" class="btn btn-primary mb-4">Tambah Data</a>
<div class="card">
      <b>Nama Toko : </b> {{$data_toko['nama_toko']}}
      <br>
      <b>Alamat : </b> {{$data_toko['alamat']}}
      <br>
      <b>Tipe Toko : </b> {{$data_toko['type']}}
    <div class="card-header">
        Daftar Produk
    </div>
    <div class="card-body">

      <table class="table table-striped table-bordered">
  <thead>
      <th scope="col">No</th>
      <th scope="col">Nama Produk</th>
      <th scope="col">Harga</th>
      <th scope="col">Deskripsi</th>
       <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
     @foreach ($data_produk as $item)
          <tr>
             <th scope="row">{{ $loop->iteration }}</th>
             <td>{{ $item->nama_produk }}</td>
             <td>{{ $item->harga }}</td>
             <td>{{ $item->deskripsi_produk }}</td>
             <td>
                <button type="button" class="btn btn-danger">Hapus</button>
                <button type="button" class="btn btn-warning">Edit</button>
             </td>    
          </tr>
     @endforeach
  </tbody>
</table>
  <div class="card-body">   
  </div>
</div>
 
@endsection