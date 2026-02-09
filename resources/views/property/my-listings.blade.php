@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-center">My Listings</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($properties->count())
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($properties as $property)
                <div class="col" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="card property-card border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative" style="transition: transform 0.3s ease;">
                        
                        @auth
                            <div class="position-absolute top-0 end-0 p-2 z-3">
                                <button type="button"
                                        class="btn btn-light btn-sm rounded-circle shadow toggle-wishlist"
                                        data-id="{{ $property->id }}"
                                        style="width: 36px; height: 36px;"
                                        onclick="event.preventDefault(); event.stopPropagation();">
                                    <i class="bi {{ in_array($property->id, $wishlistIds ?? []) ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
                                </button>
                            </div>
                        @endauth

                        @php
                            $mainImage = $property->images->first()->image_path ?? $property->image ?? null;
                        @endphp

                        <a href="{{ route('property.show', $property->id) }}">
                            @if(!empty($mainImage))
                                <img src="{{ asset('images/' . basename($mainImage)) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/400x300?text=No+Image" class="card-img-top" style="height: 200px; object-fit: cover;">
                            @endif
                        </a>

                        <div class="card-body p-4 d-flex flex-column">
                            <a href="{{ route('property.show', $property->id) }}" class="text-decoration-none text-dark">
                                <h5 class="card-title fw-semibold mb-2" style="min-height: 3rem;">{{ $property->title ?? 'Untitled Property' }}</h5>
                                <p class="small text-muted mb-2"><i class="bi bi-geo-alt-fill"></i> {{ $property->location ?? 'No location' }}</p>

                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    @if(!empty($property->bedrooms))
                                        <span class="badge rounded-pill bg-light text-dark"><i class="bi bi-house-door"></i> {{ $property->bedrooms }} Bed</span>
                                    @endif
                                    @if(!empty($property->bathrooms))
                                        <span class="badge rounded-pill bg-light text-dark"><i class="bi bi-droplet"></i> {{ $property->bathrooms }} Bath</span>
                                    @endif
                                    @if(!empty($property->property_type))
                                        <span class="badge rounded-pill bg-secondary">{{ $property->property_type }}</span>
                                    @endif
                                </div>

                                <p class="text-primary fw-bold fs-5 mb-0">
                                    RM{{ number_format((float) filter_var($property->price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION)) }}
                                </p>
                            </a>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <a href="{{ route('property.edit', $property->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('property.destroy', $property->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this listing?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $properties->links() }}
        </div>
    @else
        <div class="alert alert-info text-center">You have not posted any properties yet.</div>
    @endif
</div>
@endsection
