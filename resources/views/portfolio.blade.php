@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-center">{{ $data['title'] }}</h1>
    
    <div class="row">
        @foreach($data['portfolios'] as $portfolio)
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $portfolio['title'] }}</h5>
                    <p class="card-text">
                        <span class="badge bg-primary">{{ $portfolio['category'] }}</span>
                    </p>
                    <a href="#" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye"></i> Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection