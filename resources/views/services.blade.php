@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-center">{{ $data['title'] }}</h1>
    
    <div class="row">
        @foreach($data['services'] as $service)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="{{ $service['icon'] }} fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">{{ $service['title'] }}</h5>
                    <p class="card-text">{{ $service['desc'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection