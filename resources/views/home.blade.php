@extends('layouts.app')

@section('content')

{{-- Hero with Filter --}}
<section class="hero text-white d-flex align-items-center animate__animated animate__fadeIn"
    style="background: url('{{ asset('images/hero-bg.jpg') }}') no-repeat center center;
           background-size: cover;
           min-height: 80vh;
           width: 100%;">
    <div class="container text-center" style="background-color: rgba(0, 0, 0, 0.6); padding: 3rem 1rem;">
        <h1 class="display-3 fw-bold mb-4">Find Your Dream Home</h1>
        <p class="lead mb-5">Browse thousands of properties from trusted agents across the country.</p>

        {{-- Search & Filter Form --}}
 <form action="{{ route('properties.index') }}" method="GET" class="row g-3 align-items-end">
    {{-- Keyword --}}
    <div class="col-md-3">
        <label for="search" class="form-label">Keyword</label>
        <input type="text" name="search" id="search" class="form-control" placeholder="Title, location, etc." value="{{ request('search') }}">
    </div>

    {{-- Property Type --}}
    <div class="col-md-2">
        <label for="property_type" class="form-label">Type</label>
        <select name="property_type" id="property_type" class="form-select">
            <option value="">All Types</option>
            @foreach ($propertyTypes as $type)
                <option value="{{ $type }}" {{ request('property_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
            @endforeach
        </select>
    </div>

 {{-- State --}}
<div class="col-md-2">
    <label for="state" class="form-label">State</label>
    <select name="state" id="state" class="form-select">
        <option value="">All States</option>
        @foreach ($states as $state)
            <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>
                {{ $state }}
            </option>
        @endforeach
    </select>
</div>


    {{-- Min Price --}}
    <div class="col-md-2">
        <label for="min_price" class="form-label">Min Price</label>
        <input type="number" name="min_price" id="min_price" class="form-control" placeholder="e.g. 100000" value="{{ request('min_price') }}">
    </div>

    {{-- Max Price --}}
    <div class="col-md-2">
        <label for="max_price" class="form-label">Max Price</label>
        <input type="number" name="max_price" id="max_price" class="form-control" placeholder="e.g. 500000" value="{{ request('max_price') }}">
    </div>

    {{-- Search Button --}}
    <div class="col-md-1 d-grid">
        <button type="submit" class="btn btn-primary">Search</button>
    </div>
</form>


    </div>
</section>

{{-- Featured Properties --}}
<section class="featured-properties container mt-5 mb-5">
    <h2 class="mb-4 text-center" data-aos="fade-up">Featured Properties</h2>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($properties as $property)
            <div class="col" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                <a href="{{ route('property.show', $property->id) }}" class="text-decoration-none text-dark">
                    <div class="card property-card border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative" style="transition: transform 0.3s ease;">

                        @auth
                            <div class="position-absolute top-0 end-0 p-2 z-3">
                                <button type="button"
                                        class="btn btn-light btn-sm rounded-circle shadow toggle-wishlist"
                                        data-id="{{ $property->id }}"
                                        style="width: 36px; height: 36px;"
                                        onclick="event.preventDefault(); event.stopPropagation();">
                                    <i class="bi {{ in_array($property->id, $wishlistIds) ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
                                </button>
                            </div>
                        @endauth

                        @if(!empty($property->image) && $property->image !== 'N/A')
                            <img src="{{ asset('images/' . basename($property->image)) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/400x300?text=No+Image" class="card-img-top" style="height: 200px; object-fit: cover;">
                        @endif

                        <div class="card-body p-4 d-flex flex-column">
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

                            <div class="mt-auto">
                                <p class="text-primary fw-bold fs-5 mb-0">
                                    RM{{ number_format((float) filter_var($property->price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION)) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col text-center">
                <p>No featured properties available at the moment.</p>
            </div>
        @endforelse
    </div>
</section>

{{-- How It Works --}}
<section class="container my-5" data-aos="fade-up">
    <h2 class="text-center mb-4">How It Works</h2>
    <div class="row text-center">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <i class="bi bi-search fs-1 text-primary mb-2"></i>
            <h5>Search Properties</h5>
            <p>Find listings using filters that match your needs and budget.</p>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <i class="bi bi-heart fs-1 text-danger mb-2"></i>
            <h5>Save Your Favorites</h5>
            <p>Wishlist the properties you love for easy comparison.</p>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <i class="bi bi-chat-dots fs-1 text-success mb-2"></i>
            <h5>Contact Agents</h5>
            <p>Access agent contact details to reach out at your convenience.</p>
        </div>
    </div>
</section>

{{-- Why SmartRealEstate --}}
<section class="py-5 bg-light" data-aos="fade-up">
    <div class="container text-center">
        <h2 class="mb-4">Why SmartRealEstate?</h2>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <i class="bi bi-shield-check fs-1 text-success"></i>
                <h5 class="mt-3">Trusted Listings</h5>
                <p class="text-muted">All listings are verified and up-to-date.</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-chat-dots fs-1 text-info"></i>
                <h5 class="mt-3">AI Chatbot Support</h5>
                <p class="text-muted">24/7 assistance for property-related questions.</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-speedometer2 fs-1 text-danger"></i>
                <h5 class="mt-3">Fast & Easy</h5>
                <p class="text-muted">Search, compare, and connect in minutes.</p>
            </div>
        </div>
    </div>
</section>



@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-wishlist').forEach(function (button) {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const propertyId = this.getAttribute('data-id');
            const icon = this.querySelector('i');
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch(`/wishlist/toggle/${propertyId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'added') {
                    icon.classList.remove('bi-heart');
                    icon.classList.add('bi-heart-fill', 'text-danger');
                } else if (data.status === 'removed') {
                    icon.classList.remove('bi-heart-fill', 'text-danger');
                    icon.classList.add('bi-heart');
                }
            })
            .catch(err => {
                console.error('Error toggling wishlist:', err);
            });
        });
    });
});
</script>


@endpush
