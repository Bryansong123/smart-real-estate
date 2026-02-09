
@php
    $editing = isset($property);
    $selectedFacilities = old('facilities', $property->facilities ?? []);
    $user = Auth::user();
@endphp

<form method="POST" action="{{ $editing ? route('property.update', $property) : route('property.store') }}" enctype="multipart/form-data">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <!-- Title -->
    <div class="mb-3">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $property->title ?? '') }}" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <!-- Description -->
    <div class="mb-3">
        <label class="form-label">Description <span class="text-danger">*</span></label>
        <textarea name="description" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $property->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <!-- Price, Bedrooms, Bathrooms -->
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Price <span class="text-danger">*</span></label>
            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $property->price ?? '') }}" required>
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Bedrooms <span class="text-danger">*</span></label>
            <input type="number" name="bedrooms" class="form-control @error('bedrooms') is-invalid @enderror" value="{{ old('bedrooms', $property->bedrooms ?? '') }}" required>
            @error('bedrooms') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Bathrooms <span class="text-danger">*</span></label>
            <input type="number" name="bathrooms" class="form-control @error('bathrooms') is-invalid @enderror" value="{{ old('bathrooms', $property->bathrooms ?? '') }}" required>
            @error('bathrooms') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <!-- Built-up & PSF -->
    <div class="mb-3">
        <label class="form-label">Built-up Area (sqft)</label>
        <input type="number" name="built_up" class="form-control" value="{{ old('built_up', $property->built_up ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Price per Sqft (PSF)</label>
        <input type="number" name="psf" class="form-control" value="{{ old('psf', $property->psf ?? '') }}" step="0.01">
    </div>

    <!-- Land Area -->
    <div class="mb-3">
        <label class="form-label">Land Area (sqft)</label>
        <input type="number" name="land_area" class="form-control" value="{{ old('land_area', $property->land_area ?? '') }}">
    </div>

    <!-- Property Meta -->
    <div class="mb-3">
        <label class="form-label">Property Type <span class="text-danger">*</span></label>
        <input type="text" name="property_type" class="form-control @error('property_type') is-invalid @enderror" value="{{ old('property_type', $property->property_type ?? '') }}" required>
        @error('property_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <!-- Furnishing -->
    <div class="mb-3">
        <label class="form-label">Furnishing</label>
        <select name="furnishing" class="form-select">
            <option value="">Select</option>
            @foreach(['Unfurnished', 'Partially Furnished', 'Fully Furnished'] as $option)
                <option value="{{ $option }}" {{ old('furnishing', $property->furnishing ?? '') == $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        </select>
    </div>

    <!-- Agent Info -->
    <div class="mb-3">
        <label class="form-label">Agent Name</label>
        <input type="text" name="agent_name" class="form-control" value="{{ old('agent_name', $property->agent_name ?? $user->name ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Contact Number</label>
        <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', $property->contact_number ?? $user->phone ?? '') }}">
    </div>

    <!-- Location -->
    <div class="mb-3">
        <label class="form-label">Location (Full Address) <span class="text-danger">*</span></label>
        <input type="text" name="location" id="locationInput" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $property->location ?? '') }}" required>
        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <!-- Facilities -->
    @include('partials.property.facilities-form', ['selectedFacilities' => $selectedFacilities])


    <!-- Listing Type -->
    <div class="mb-3">
        <label class="form-label">Listing Type</label>
        <select name="listing_type" class="form-select">
            <option value="sale" {{ old('listing_type', $property->listing_type ?? '') == 'sale' ? 'selected' : '' }}>For sale</option>
            <option value="rent" {{ old('listing_type', $property->listing_type ?? '') == 'rent' ? 'selected' : '' }}>For rent</option>
        </select>
    </div>

    <!-- Miscellaneous Info -->
    @foreach(['tenure', 'title_type', 'unit_type', 'occupancy', 'facing_direction', 'developer', 'completion_year', 'completion_date', 'total_units'] as $field)
        <div class="mb-3">
            <label class="form-label">{{ ucwords(str_replace('_', ' ', $field)) }}</label>
            <input type="{{ $field === 'completion_date' ? 'date' : 'text' }}" name="{{ $field }}" class="form-control" value="{{ old($field, $property->$field ?? '') }}">
        </div>
    @endforeach

    <!-- Images -->
    <div class="mb-3">
        <label class="form-label">Upload Images</label>
        <input type="file" name="images[]" class="form-control" multiple>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn btn-success">
        {{ $editing ? 'Update Property' : 'List Property' }}
    </button>
</form>

@push('scripts')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places"></script>
    <script>
        function initAutocomplete() {
            const input = document.getElementById('locationInput');
            if (input) {
                new google.maps.places.Autocomplete(input, {
                    types: ['geocode'],
                    componentRestrictions: { country: "my" }
                });
            }
        }
        window.addEventListener('load', initAutocomplete);
    </script>
@endpush
