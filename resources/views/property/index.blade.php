@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">All Properties</h1>

    <!-- Search & Filter Form -->
 <form method="GET" action="{{ url()->current() }}" class="mb-4">
    <div class="row g-3 align-items-end row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5">

        <div class="col">
            <label class="form-label">Keyword</label>
            <input type="text" name="keyword" class="form-control" placeholder="Title, location..." value="{{ request('keyword') }}">
        </div>

        <div class="col">
            <label class="form-label">State</label>
            <select name="state" class="form-select">
                <option value="">All States</option>
                @foreach($states as $state)
                    <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>{{ $state }}</option>
                @endforeach
            </select>
        </div>

        <div class="col">
            <label class="form-label">Type</label>
            <select name="property_type" class="form-select">
                <option value="">All Types</option>
                @foreach($propertyTypes as $type)
                    <option value="{{ $type }}" {{ request('property_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
        </div>

        <div class="col">
            <label class="form-label">Price (RM)</label>
            <div class="input-group">
                <input type="number" name="min_price" class="form-control" placeholder="Min" value="{{ request('min_price') }}">
                <input type="number" name="max_price" class="form-control" placeholder="Max" value="{{ request('max_price') }}">
            </div>
        </div>

        <div class="col">
            <label class="form-label">Built-up (sqft)</label>
            <div class="input-group">
                <input type="number" name="min_built_up" class="form-control" placeholder="Min" value="{{ request('min_built_up') }}">
                <input type="number" name="max_built_up" class="form-control" placeholder="Max" value="{{ request('max_built_up') }}">
            </div>
        </div>

        <div class="col">
            <label class="form-label">Bedrooms</label>
            <input type="number" name="bedrooms" class="form-control" min="0" value="{{ request('bedrooms') }}">
        </div>

        <div class="col">
            <label class="form-label">Bathrooms</label>
            <input type="number" name="bathrooms" class="form-control" min="0" value="{{ request('bathrooms') }}">
        </div>

        <div class="col">
            <label class="form-label">Sort By</label>
            <select name="sort" class="form-select">
                <option value="">Default</option>
                <option value="lowest" {{ request('sort') == 'lowest' ? 'selected' : '' }}>Lowest Price</option>
                <option value="highest" {{ request('sort') == 'highest' ? 'selected' : '' }}>Highest Price</option>
            </select>
        </div>

        <div class="col">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>

    </div>
</form>


    <!-- Toggle Grid/List -->
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-outline-secondary me-2 active" id="gridViewBtn">Grid</button>
        <button class="btn btn-outline-secondary" id="listViewBtn">List</button>
    </div>

    @if($properties->count())
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="propertyContainer">
            @foreach($properties as $property)
                <div class="col">
                    <a href="{{ route('properties.detail', $property->id) }}" class="text-decoration-none text-dark">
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

                            @if(!empty($property->image) && $property->image !== 'N/A')
                                <img src="{{ asset('images/' . basename($property->image)) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/400x300?text=No+Image" class="card-img-top" style="height: 200px; object-fit: cover;">
                            @endif

                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="card-title fw-semibold mb-2" style="min-height: 3rem;">{{ $property->title ?? 'Untitled Property' }}</h5>
                                <p class="small text-muted mb-2"><i class="bi bi-geo-alt-fill"></i> {{ $property->location ?? 'No location' }}</p>

                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    @if($property->bedrooms)
                                        <span class="badge rounded-pill bg-light text-dark"><i class="bi bi-house-door"></i> {{ $property->bedrooms }} Bed</span>
                                    @endif
                                    @if($property->bathrooms)
                                        <span class="badge rounded-pill bg-light text-dark"><i class="bi bi-droplet"></i> {{ $property->bathrooms }} Bath</span>
                                    @endif
                                    @if($property->property_type)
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
            @endforeach
        </div>

        <div class="mt-4">
            {{ $properties->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-info">No properties found based on your filters.</div>
    @endif
</div>

@push('scripts')
<script>
    // View Toggle
    const gridViewBtn = document.getElementById('gridViewBtn');
    const listViewBtn = document.getElementById('listViewBtn');
    const propertyContainer = document.getElementById('propertyContainer');

    gridViewBtn.addEventListener('click', () => {
        propertyContainer.classList.remove('list-view');
        gridViewBtn.classList.add('active');
        listViewBtn.classList.remove('active');
    });

    listViewBtn.addEventListener('click', () => {
        propertyContainer.classList.add('list-view');
        gridViewBtn.classList.remove('active');
        listViewBtn.classList.add('active');
    });

    // Wishlist Toggle
    document.querySelectorAll('.toggle-wishlist').forEach(button => {
        button.addEventListener('click', function () {
            const propertyId = this.dataset.id;
            const icon = this.querySelector('i');

            fetch(`/wishlist/toggle/${propertyId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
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
            });
        });
    });
</script>

<style>
    #propertyContainer.list-view .col {
        flex: 0 0 100%;
        max-width: 100%;
    }

    #propertyContainer.list-view .property-card {
        display: flex;
        flex-direction: row;
    }

    #propertyContainer.list-view .property-card img {
        width: 300px;
        height: auto;
        object-fit: cover;
    }

    #propertyContainer.list-view .card-body {
        flex: 1;
    }
</style>
@endpush
@endsection
