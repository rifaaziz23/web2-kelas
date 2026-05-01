@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1 class="display-4">{{ $data['welcome'] }}</h1>
            <p class="lead">Ini adalah halaman utama website kami</p>
            <hr class="my-4">
            <p>Website ini dibuat dengan Laravel</p>
            <a href="{{ route('about') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-arrow-right"></i> Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Cepat</h5>
                    <p class="card-text">Website dengan performa tinggi</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Aman</h5>
                    <p class="card-text">Keamanan data terjamin</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-mobile-alt fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Responsive</h5>
                    <p class="card-text">Tampilan di semua perangkat</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection