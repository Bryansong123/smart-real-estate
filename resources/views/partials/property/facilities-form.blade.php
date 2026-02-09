<!-- Facilities & Amenities -->
<div class="mb-3">
    <label class="form-label">Facilities & Amenities</label>
    <div class="row">
        @php
            $allFacilities = [
                'Swimming Pool', 'Gymnasium', 'Playground', '24-Hour Security', 'Parking',
                'BBQ Area', 'Tennis Court', 'Sauna', 'Mini Market', 'Surau',
                'Jogging Track', 'Function Room', 'Lounge', 'Cafeteria', 'Library',
                'Basketball Court', 'Jacuzzi', 'Nursery', 'Sky Garden', 'Multipurpose Hall',
                'Wading Pool', 'Yoga Room', 'Games Room', 'Roof Garden', 'Reading Room',
                'Meeting Room', 'Reception Lobby', 'Lift Access', 'Visitor Parking', 'Covered Parking',
                'Access Card', 'CCTV Surveillance', 'Fire Alarm System', 'Intercom System', 'Laundry Room',
                'Pet Friendly', 'Smoke Detector', 'Bicycle Bay', 'Green Building Features',
                'Wi-Fi Zone', 'EV Charging Station', 'Recycling Center', 'Business Centre',
                'Pantry', 'Private Garden'
            ];
        @endphp

        @foreach($allFacilities as $facility)
            <div class="col-md-4">
                <div class="form-check">
                    <input type="checkbox" 
                           name="facilities[]" 
                           value="{{ $facility }}" 
                           id="facility_{{ Str::slug($facility) }}" 
                           class="form-check-input"
                           {{ in_array($facility, old('facilities', $selectedFacilities ?? [])) ? 'checked' : '' }}>
                    <label class="form-check-label" for="facility_{{ Str::slug($facility) }}">
                        {{ $facility }}
                    </label>
                </div>
            </div>
        @endforeach
    </div>
</div>
