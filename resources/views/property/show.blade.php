@extends('layouts.app')

@section('title', $property->title)

@section('content')
<div class="container my-5">
    <div class="row">
        <!-- Property Images -->
        <div class="col-md-6">
            <img src="{{ $property->image_url }}" alt="{{ $property->title }}" class="img-fluid rounded">

        </div>

        <!-- Property Details -->
        <div class="col-md-6">
            <h1>{{ $property->title }}</h1>
            <h4 class="text-primary">${{ number_format($property->price, 2) }}</h4>
            <p><strong>Address:</strong> {{ $property->address }}</p>

            <div class="d-flex mb-3">
                <div class="me-4">
                    <i class="bi bi-house-door-fill"></i> Bedrooms: {{ $property->bedrooms }}
                </div>
                <div class="me-4">
                    <i class="bi bi-bucket-fill"></i> Bathrooms: {{ $property->bathrooms }}
                </div>
                <div>
                    <i class="bi bi-arrows-fullscreen"></i> Area: {{ $property->area }} sqft
                </div>
            </div>

            <p>{{ $property->description }}</p>

            <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">Back to Listings</a>
        </div>
    </div>
</div>
@endsection
