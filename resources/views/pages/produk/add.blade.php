@extends('layouts.master')

@section('konten')
    <div class="card">
        <div class="card-header">tambah data produk</div>
        <div class="card-body">
            <form action="/product" method="POST">
                @csrf
              <div class="row">
                   <div class="cel-sm-6">
                        <div class="mb-3">
                             <label class="form-label">Nama produk</label>
                             <input type="email" name="nama_produk" class="form-control">
                             <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
                        </div>
                   </div>
                   <div class="cel-sm-6">
                        <div class="mb-3">
                             <label class="form-label">Harga Produk</label>
                             <input type="email" name="harga_produk" class="form-control">
                        </div>
                   </div>
                   <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" name="deskripsi" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
                            <label for="floatingTextarea">Deskripsi Produk</label>
                          </div>
                   </div>
                   <div class="col-sm-12 mt-3">
                    <button type="submit" class="btn btn-primary">Tambah Data</button>
                   </div>
              </div>
            </form>
        </div>
    </div>
@endsection