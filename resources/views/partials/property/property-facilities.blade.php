@if(!empty($property->facilities) && is_array($property->facilities) && count($property->facilities) > 0)
    <h5 class="mt-5 mb-3 fw-semibold">
        <i class="bi bi-stars text-primary me-2"></i>Facilities & Amenities
    </h5>

    @php
        function getFacilityIcon($facility) {
            $map = [
                'Swimming Pool' => 'bi-water',
                'Gymnasium' => 'bi-dumbbell',
                'Playground' => 'bi-balloon-heart-fill',
                '24-Hour Security' => 'bi-shield-lock-fill',
                'Parking' => 'bi-car-front',
                'BBQ Area' => 'bi-fire',
                'Tennis Court' => 'bi-tencent-qq',
                'Sauna' => 'bi-droplet-half',
                'Mini Market' => 'bi-shop',
                'Surau' => 'bi-moon-stars',
                'Jogging Track' => 'bi-person-walking',
                'Function Room' => 'bi-people',
                'Lounge' => 'bi-cup-straw',
                'Cafeteria' => 'bi-cup-hot',
                'Library' => 'bi-book',
                'Basketball Court' => 'bi-dribbble',
                'Jacuzzi' => 'bi-droplet',
                'Nursery' => 'bi-flower1',
                'Sky Garden' => 'bi-cloud-sun',
                'Multipurpose Hall' => 'bi-building',
                'Wading Pool' => 'bi-droplet-fill',
                'Yoga Room' => 'bi-activity',
                'Games Room' => 'bi-controller',
                'Roof Garden' => 'bi-flower3',
                'Reading Room' => 'bi-book-half',
                'Meeting Room' => 'bi-person-video3',
                'Reception Lobby' => 'bi-person-standing',
                'Lift Access' => 'bi-box-arrow-up',
                'Visitor Parking' => 'bi-car-front-fill',
                'Covered Parking' => 'bi-car-front-fill',
                'Access Card' => 'bi-credit-card',
                'CCTV Surveillance' => 'bi-camera-video-fill',
                'Fire Alarm System' => 'bi-bell-fill',
                'Intercom System' => 'bi-telephone-fill',
                'Laundry Room' => 'bi-basket2-fill',
                'Pet Friendly' => 'bi-paw',
                'Smoke Detector' => 'bi-exclamation-triangle-fill',
                'Bicycle Bay' => 'bi-bicycle',
                'Green Building Features' => 'bi-leaf',
                'Wi-Fi Zone' => 'bi-wifi',
                'EV Charging Station' => 'bi-lightning-charge-fill',
                'Recycling Center' => 'bi-recycle',
                'Business Centre' => 'bi-briefcase-fill',
                'Pantry' => 'bi-cup-hot-fill',
                'Private Garden' => 'bi-flower2',
            ];

            foreach ($map as $key => $icon) {
                if (stripos($facility, $key) !== false) return $icon;
            }

            return 'bi-star'; // default icon
        }
    @endphp

    <div class="row row-cols-1 row-cols-md-3 g-3">
        @foreach ($property->facilities as $facility)
            <div class="col">
                <div class="bg-light p-3 rounded shadow-sm h-100 d-flex align-items-center">
                    <i class="{{ getFacilityIcon($facility) }} text-primary me-3 fs-5"></i>
                    <div class="fw-semibold">{{ $facility }}</div>
                </div>
            </div>
        @endforeach
    </div>
@endif
