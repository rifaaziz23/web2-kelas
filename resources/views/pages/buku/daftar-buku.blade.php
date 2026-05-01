@extends('layouts.template')

@section('content')
    <div class="container mt-3">
        <h1>Halaman Buku</h1>
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="card">
        <div class="card-body">
            <div class="card-header mb-3">
                <h5>Halaman ini menampilkan daftar buku kami</h5>
            </div>

            <div class="mb-3">
                <a href="{{ route('form-create') }}" class="btn btn-primary">Tambah Data</a>
            </div>

        </div>


    </div>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Judul Buku</th>
                <th scope="col">Penulis</th>
                <th scope="col">Tahun Terbit</th>
                <th scope="col">Harga</th>
                <th scope="col">Stok</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataBuku as $buku)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->tahun_terbit }}</td>
                    <td>{{ $buku->harga }}</td>
                    <td>{{ $buku->stok }}</td>
                    <td>
                        <button type="button" class="btn btn-danger">Hapus</button>
                        <a href="{{ route('edit-buku', ['id' => $buku->id]) }}" class="btn btn-warning">Edit</a>
                        <a href="{{ route('detail-buku', ['id' => $buku->id]) }}" class="btn btn-info">Detail</a>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
    </div>
    </div>
@endsection
