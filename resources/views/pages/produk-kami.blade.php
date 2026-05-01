@extends('layouts.template')

@section('content')
    <div class="container mt-3">
            <h1>Halaman Produk Kami</h1>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="card-header mb-3">
                <h5>Halaman ini menampilkan daftar produk kami</h5>
            </div>

            <div class="mb-3">
                <button type="button" class="btn btn-primary">Tambah Data</button>
            </div>
            
        </div>
       

        </div>
        <table class="table">
        <thead>
            <tr>
            <th scope="col">No</th>
            <th scope="col">Nama Produk</th>
            <th scope="col">Harga</th>
            <th scope="col">Stok</th>
            <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <th scope="row">1</th>
            <td>Laptop</td>
            <td>1000000</td>
            <td>10</td>
            <td>
                <button type="button" class="btn btn-danger">Hapus</button>
                <button type="button" class="btn btn-warning">Edit</button>
            </td>
            </tr>
            
        </tbody>
        </table>
        </div>
    </div>

@endsection