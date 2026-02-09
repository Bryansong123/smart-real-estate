@foreach($properties as $property)
    <div class="card mb-3 shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="row g-0 align-items-center">
            <div class="col-md-4">
                <img src="{{ asset('images/' . $property->image) }}"
                     class="img-fluid w-100 h-100"
                     style="object-fit: cover;"
                     alt="{{ $property->title }}">
            </div>
            <div class="col-md-8 d-flex">
                <div class="card-body d-flex flex-column justify-content-between py-2 px-3 w-100">
                    <div class="mb-2">
                        <h6 class="card-title mb-1 fw-semibold">{{ $property->title }}</h6>
                        <p class="text-muted small mb-1">
                            <i class="bi bi-geo-alt-fill me-1"></i> {{ $property->location }}
                        </p>
                        <p class="text-success fw-semibold mb-1">RM {{ number_format($property->price) }}</p>
                        <p class="text-secondary small mb-0">
                            🛏️ {{ $property->bedrooms ?? 'N/A' }} Beds |
                            🛁 {{ $property->bathrooms ?? 'N/A' }} Baths
                        </p>
                    </div>
                    <div>
                        <a href="{{ url('/properties/' . $property->id) }}" class="btn btn-outline-primary btn-sm">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
