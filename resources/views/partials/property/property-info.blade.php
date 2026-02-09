{{-- Property Info Table --}}
<h5 class="mt-5 mb-3 fw-semibold">
    <i class="bi bi-info-circle-fill text-primary me-2"></i>Property Details
</h5>


<div class="row row-cols-1 row-cols-md-3 g-3">
    @if(!empty($property->property_type) && $property->property_type !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-house-door-fill text-primary me-2"></i>
                <small class="text-muted">Property Type</small>
                <div class="fw-semibold">{{ $property->property_type }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->project_title) && $property->project_title !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-building text-primary me-2"></i>
                <small class="text-muted">Project Title</small>
                <div class="fw-semibold">{{ $property->project_title }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->listing_id) && $property->listing_id !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-hash text-primary me-2"></i>
                <small class="text-muted">Listing ID</small>
                <div class="fw-semibold">{{ $property->listing_id }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->listing_type) && $property->listing_type !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-tags-fill text-primary me-2"></i>
                <small class="text-muted">Listing Type</small>
                <div class="fw-semibold">{{ $property->listing_type }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->built_up_price) && $property->built_up_price !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-cash-coin text-primary me-2"></i>
                <small class="text-muted">Price (Built-up)</small>
                <div class="fw-semibold">{{ $property->built_up_price }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->land_area_price) && $property->land_area_price !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-cash-stack text-primary me-2"></i>
                <small class="text-muted">Price (Land Area)</small>
                <div class="fw-semibold">{{ $property->land_area_price }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->built_up) && $property->built_up !== 'N/A' && $property->built_up !== '- sqft')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-fullscreen text-primary me-2"></i>
                <small class="text-muted">Built-up Area</small>
                <div class="fw-semibold">{{ $property->built_up }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->land_area) && $property->land_area !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-arrows-fullscreen text-primary me-2"></i>
                <small class="text-muted">Land Area</small>
                <div class="fw-semibold">{{ $property->land_area }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->furnishing) && $property->furnishing !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-lamp-fill text-primary me-2"></i>
                <small class="text-muted">Furnishing</small>
                <div class="fw-semibold">{{ $property->furnishing }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->tenure) && $property->tenure !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-calendar-check-fill text-primary me-2"></i>
                <small class="text-muted">Tenure</small>
                <div class="fw-semibold">{{ $property->tenure }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->land_title) && $property->land_title !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-file-earmark-text-fill text-primary me-2"></i>
                <small class="text-muted">Land Title</small>
                <div class="fw-semibold">{{ $property->land_title }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->title_type) && $property->title_type !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-bookmark-star-fill text-primary me-2"></i>
                <small class="text-muted">Title Type</small>
                <div class="fw-semibold">{{ $property->title_type }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->unit_type) && $property->unit_type !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-door-open-fill text-primary me-2"></i>
                <small class="text-muted">Unit Type</small>
                <div class="fw-semibold">{{ $property->unit_type }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->occupancy) && $property->occupancy !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-people-fill text-primary me-2"></i>
                <small class="text-muted">Occupancy</small>
                <div class="fw-semibold">{{ $property->occupancy }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->facing_direction) && $property->facing_direction !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-compass-fill text-primary me-2"></i>
                <small class="text-muted">Facing Direction</small>
                <div class="fw-semibold">{{ $property->facing_direction }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->available_date) && $property->available_date !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-calendar-event-fill text-primary me-2"></i>
                <small class="text-muted">Available Date</small>
                <div class="fw-semibold">{{ $property->available_date }}</div>
            </div>
        </div>
    @endif

    @if(!empty($property->state) && $property->state !== 'N/A')
        <div class="col">
            <div class="bg-light p-3 rounded shadow-sm h-100">
                <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                <small class="text-muted">State</small>
                <div class="fw-semibold">{{ $property->state }}</div>
            </div>
        </div>
    @endif
</div>

@include('partials.property.property-facilities', ['property' => $property])

{{-- Description --}}
@if(!empty($property->description))
    <h5 class="mt-5 mb-3 fw-semibold">
        <i class="bi bi-card-text text-primary me-2"></i>Description
    </h5>
    <div class="bg-light p-4 rounded shadow-sm">
        <p class="mb-0" style="white-space: pre-line;">{{ $property->description }}</p>
    </div>
@endif
