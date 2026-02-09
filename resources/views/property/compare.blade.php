@extends('layouts.app')

@section('title', 'Compare Properties')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center text-primary">Compare Properties</h2>

    {{-- Export & Back Buttons --}}
    <div class="d-flex justify-content-end align-items-center mb-4 flex-wrap">
        <form action="{{ route('compare.export') }}" method="GET" class="d-inline">
            <input type="hidden" name="compare" value="{{ implode(',', $properties->pluck('id')->toArray()) }}">
            <button type="submit" class="btn btn-outline-secondary">
                <i class="bi bi-file-earmark-pdf"></i> Download PDF
            </button>
        </form>
        <a href="{{ route('wishlist.index') }}" class="btn btn-secondary ms-2">
            ← Back to Wishlist
        </a>
    </div>

    @if(count($properties) >= 2)
        {{-- Toggle to show only differences --}}
        <div class="form-check form-switch text-end mb-3">
            <input class="form-check-input" type="checkbox" id="toggleDifferences">
            <label class="form-check-label" for="toggleDifferences">Show Only Differences</label>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered shadow-sm align-middle text-center w-100" style="table-layout: fixed;">
                <thead class="table-primary text-dark">
                    <tr>
                        <th class="bg-light" style="width: 200px;">Attribute</th>
                        @foreach($properties as $property)
                            <th class="bg-white text-primary fw-semibold" style="width: 200px;">
                                {{ $property->title }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                {{-- Image --}}
                <tr>
                    <th>Image</th>
                    @foreach($properties as $property)
                        <td>
                            <img 
                                src="{{ asset('images/' . basename($property->image ?? 'placeholder.png')) }}" 
                                alt="{{ $property->title }}" 
                                class="img-thumbnail rounded shadow-sm" 
                                style="height: 150px; width: 100%; object-fit: cover;">
                        </td>
                    @endforeach
                </tr>

                {{-- Price --}}
                <tr><th>Price</th>@foreach($properties as $property)<td>RM{{ number_format((float) $property->price, 2) }}</td>@endforeach</tr>
                <tr><th>Location</th>@foreach($properties as $property)<td>{{ $property->location }}</td>@endforeach</tr>
                <tr><th>Bedrooms</th>@foreach($properties as $property)<td>{{ $property->bedrooms ?? '-' }}</td>@endforeach</tr>
                <tr><th>Bathrooms</th>@foreach($properties as $property)<td>{{ $property->bathrooms ?? '-' }}</td>@endforeach</tr>
                <tr><th>Type</th>@foreach($properties as $property)<td>{{ $property->property_type ?? '-' }}</td>@endforeach</tr>
                <tr><th>Furnishing</th>@foreach($properties as $property)<td>{{ $property->furnishing ?? '-' }}</td>@endforeach</tr>
                <tr><th>Built-up Size</th>@foreach($properties as $property)<td>{{ $property->built_up ?? '-' }} sqft</td>@endforeach</tr>
                <tr><th>Built-up Price</th>@foreach($properties as $property)<td>RM{{ $property->built_up_price ?? '-' }}</td>@endforeach</tr>
                <tr><th>Land Area</th>@foreach($properties as $property)<td>{{ $property->land_area ?? '-' }} sqft</td>@endforeach</tr>
                <tr><th>Land Area Price</th>@foreach($properties as $property)<td>RM{{ $property->land_area_price ?? '-' }}</td>@endforeach</tr>
                <tr><th>Tenure</th>@foreach($properties as $property)<td>{{ $property->tenure ?? '-' }}</td>@endforeach</tr>
                <tr><th>Listing Type</th>@foreach($properties as $property)<td>{{ $property->listing_type ?? '-' }}</td>@endforeach</tr>
                <tr><th>Unit Type</th>@foreach($properties as $property)<td>{{ $property->unit_type ?? '-' }}</td>@endforeach</tr>
                <tr><th>Title Type</th>@foreach($properties as $property)<td>{{ $property->title_type ?? '-' }}</td>@endforeach</tr>
                <tr><th>Occupancy</th>@foreach($properties as $property)<td>{{ $property->occupancy ?? '-' }}</td>@endforeach</tr>
                <tr><th>Facing Direction</th>@foreach($properties as $property)<td>{{ $property->facing_direction ?? '-' }}</td>@endforeach</tr>
                <tr><th>Agent Name</th>@foreach($properties as $property)<td>{{ $property->agent_name ?? '-' }}</td>@endforeach</tr>
                <tr><th>Contact Number</th>@foreach($properties as $property)<td>{{ $property->contact_number ?? '-' }}</td>@endforeach</tr>

                {{-- Facilities --}}
                <tr>
                    <th>Facilities</th>
                    @foreach($properties as $property)
                        @php
                            $rawFacilities = is_array($property->facilities) ? implode(',', $property->facilities) : $property->facilities;
                            $facilities = array_filter(array_map('trim', explode(',', $rawFacilities ?? '')));
                        @endphp
                        <td class="text-center" style="word-break: break-word; white-space: normal;">
                            {{ count($facilities) ? implode(', ', $facilities) : '-' }}
                        </td>
                    @endforeach
                </tr>

                {{-- Action --}}
                <tr>
                    <th>Action</th>
                    @foreach($properties as $property)
                        <td>
                            <a href="{{ route('property.show', $property->id) }}" class="btn btn-outline-primary btn-sm w-100">View</a>
                        </td>
                    @endforeach
                </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-warning text-center">
            Please select at least two properties to compare.
        </div>
    @endif

    <div class="text-center mt-4">
        <a href="{{ route('wishlist.index') }}" class="btn btn-secondary">← Back to Wishlist</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('toggleDifferences').addEventListener('change', function () {
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const cells = Array.from(row.querySelectorAll('td')).map(cell => cell.textContent.trim());
        const allEmpty = cells.every(val => val === '' || val === '-' || val === '❌');
        const allSame = cells.every(val => val === cells[0]);
        row.style.display = (this.checked && (allEmpty || allSame)) ? 'none' : '';
    });
});
</script>
@endpush
