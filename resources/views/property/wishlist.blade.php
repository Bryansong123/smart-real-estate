@extends('layouts.app')

@section('title', 'Saved Properties')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center text-primary">Your Saved Properties</h2>

    @if($wishlistedProperties->count())
        <form id="compareForm" action="{{ route('compare.index') }}" method="GET">
            {{-- Select All Checkbox --}}
            <div class="d-flex justify-content-end mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                    <label class="form-check-label" for="selectAllCheckbox">
                        Select All
                    </label>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($wishlistedProperties as $property)
                    <div class="col">
                        <div class="card property-card border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative">

                            {{-- Compare Checkbox --}}
                            <div class="position-absolute top-0 start-0 m-2 z-3">
                                <input 
                                    type="checkbox" 
                                    name="ids[]" 
                                    value="{{ $property->id }}" 
                                    class="form-check-input compare-checkbox"
                                    title="Select for comparison">
                            </div>

                            {{-- AJAX Toggle Heart --}}
                            @auth
                                <div class="position-absolute top-0 end-0 m-2 z-3" onclick="event.stopPropagation();">
                                    <button 
                                        type="button"
                                        class="btn btn-light btn-sm rounded-circle shadow toggle-wishlist" 
                                        data-id="{{ $property->id }}"
                                        style="width: 36px; height: 36px;">
                                        <i class="bi bi-heart-fill text-danger"></i>
                                    </button>
                                </div>
                            @endauth

                            {{-- Property Image --}}
                            @if(!empty($property->image) && $property->image !== 'N/A')
                                <img src="{{ asset('images/' . basename($property->image)) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/400x300?text=No+Image" class="card-img-top" alt="No Image Available">
                            @endif

                            {{-- Card Body --}}
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-semibold text-truncate">{{ $property->title ?? 'Untitled' }}</h5>
                                <p class="small text-muted mb-1"><i class="bi bi-geo-alt-fill"></i> {{ $property->location ?? 'No location' }}</p>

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

                                <p class="text-primary fw-bold fs-5 mt-auto">
                                    RM{{ number_format((float) filter_var($property->price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION)) }}
                                </p>

                                <a href="{{ route('property.show', $property->id) }}" class="btn btn-outline-primary w-100 mt-2">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Compare Button --}}
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary" id="compareButton" disabled>
                    Compare Selected
                </button>
            </div>
        </form>
    @else
        <div class="alert alert-info text-center">
            You haven't saved any properties yet.
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.compare-checkbox');
        const compareButton = document.getElementById('compareButton');
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');

        // Enable/disable Compare button based on selection
        function updateCompareButton() {
            const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
            compareButton.disabled = checkedCount < 2;
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateCompareButton);
        });

        // Handle "Select All"
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateCompareButton();
            });
        }

        // Wishlist Toggle (AJAX)
        document.querySelectorAll('.toggle-wishlist').forEach(function (button) {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const icon = this.querySelector('i');
                const propertyId = this.getAttribute('data-id');

                fetch(`/wishlist/toggle/${propertyId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'removed') {
                        this.closest('.col').remove();
                    } else if (data.status === 'added') {
                        icon.classList.remove('bi-heart');
                        icon.classList.add('bi-heart-fill', 'text-danger');
                    }
                })
                .catch(error => {
                    console.error('Error toggling wishlist:', error);
                });
            });
        });
    });
</script>
@endpush
