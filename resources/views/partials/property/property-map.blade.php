{{-- Location Map --}}
<h5 class="mt-5 mb-3 fw-semibold">
    <i class="bi bi-geo-alt-fill text-primary me-2"></i>Location
</h5>

<div id="map" class="ratio ratio-16x9 shadow rounded mb-4" style="min-height: 400px;"></div>

@if($property->latitude && $property->longitude)

    <h5 class="mb-3 fw-semibold">Nearby Amenities</h5>

    <div class="mb-3 d-flex flex-wrap gap-2 align-items-center">
        <label class="fw-semibold me-2">Travel Mode:</label>
        <select id="travel-mode" class="form-select form-select-sm w-auto">
            <option value="DRIVING">Driving</option>
            <option value="WALKING">Walking</option>
            <option value="TRANSIT">Transit</option>
        </select>

        <input type="text" id="travel-destination" class="form-control form-control-sm w-auto" placeholder="e.g. KLCC, Hospital">
        <button class="btn btn-sm btn-primary" onclick="estimateCustomCommute()">Estimate Time</button>
    </div>

    <div id="travel-result" class="small text-muted mb-3"></div>
    <div id="directions-panel" class="bg-light p-3 rounded shadow-sm small mb-4" style="display: none;"></div>

    <div class="mb-3 border-bottom pb-2 overflow-auto">
        <ul class="nav nav-pills flex-nowrap" id="amenity-tabs" style="gap: 0.5rem;"></ul>
    </div>

    <div id="amenities" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4"></div>

    <div class="text-center mt-3" id="show-more-container" style="display: none;">
        <button class="btn btn-outline-primary btn-sm" id="show-more-btn">Show More</button>
    </div>

    <script 
        src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&callback=initMap" 
        async 
        defer>
    </script>

    <script>
    // Define the callback function globally so Google can find it
    window.initMap = function() {
        
        // --- 1. Map Setup ---
        const propertyLocation = { lat: {{ $property->latitude }}, lng: {{ $property->longitude }} };
        
        const map = new google.maps.Map(document.getElementById("map"), {
            center: propertyLocation,
            zoom: 15,
        });

        new google.maps.Marker({
            position: propertyLocation,
            map: map,
            title: "{{ $property->title }}",
            animation: google.maps.Animation.DROP,
        });

        // --- 2. Directions Service ---
        const directionsService = new google.maps.DirectionsService();
        const directionsRenderer = new google.maps.DirectionsRenderer({
            map: map,
            suppressMarkers: false
        });

        // --- 3. Places & Amenities Setup ---
        const travelModeSelect = document.getElementById("travel-mode");
        const amenitiesContainer = document.getElementById("amenities");
        const tabContainer = document.getElementById("amenity-tabs");
        const showMoreBtn = document.getElementById("show-more-btn");
        const showMoreContainer = document.getElementById("show-more-container");
        
        const service = new google.maps.places.PlacesService(map);
        const distanceService = new google.maps.DistanceMatrixService();

        const amenityTypes = [
            { key: "school", label: "Schools", icon: "bi-mortarboard" },
            { key: "university", label: "Universities", icon: "bi-building" },
            { key: "restaurant", label: "Restaurants", icon: "bi-cup-straw" },
            { key: "cafe", label: "Cafes", icon: "bi-cup-hot" },
            { key: "supermarket", label: "Supermarkets", icon: "bi-basket" },
            { key: "shopping_mall", label: "Malls", icon: "bi-shop-window" },
            { key: "grocery_or_supermarket", label: "Groceries", icon: "bi-bag" },
            { key: "hospital", label: "Hospitals", icon: "bi-hospital" },
            { key: "pharmacy", label: "Pharmacies", icon: "bi-capsule" },
            { key: "clinic", label: "Clinics", icon: "bi-heart-pulse" },
            { key: "atm", label: "ATMs", icon: "bi-credit-card-2-front" },
            { key: "bank", label: "Banks", icon: "bi-bank" },
            { key: "gas_station", label: "Petrol Stations", icon: "bi-fuel-pump" },
            { key: "transit_station", label: "Transit Stations", icon: "bi-bus-front" },
            { key: "bus_station", label: "Bus Stops", icon: "bi-bus-front-fill" },
            { key: "train_station", label: "Train Stations", icon: "bi-train-front" },
            { key: "light_rail_station", label: "LRT/MRT", icon: "bi-train-lightrail-front" },
            { key: "park", label: "Parks", icon: "bi-tree" },
            { key: "gym", label: "Gyms", icon: "bi-dumbbell" },
            { key: "movie_theater", label: "Cinemas", icon: "bi-film" },
            { key: "post_office", label: "Post Offices", icon: "bi-mailbox" },
            { key: "police", label: "Police Stations", icon: "bi-shield-lock" },
            { key: "fire_station", label: "Fire Stations", icon: "bi-fire" },
            { key: "library", label: "Libraries", icon: "bi-book" },
        ];

        let allAmenities = {};
        let currentType = "";
        let currentPage = 1;

        // --- Helper Functions ---

        function createTab(type, index) {
            const tab = document.createElement('li');
            tab.className = 'nav-item';
            tab.innerHTML = `
                <button class="nav-link ${index === 0 ? 'active' : ''}" id="tab-${type.key}">
                    <i class="bi ${type.icon} me-1"></i>${type.label}
                </button>`;
            tab.querySelector('button').addEventListener('click', () => {
                showAmenities(type.key);
            });
            tabContainer.appendChild(tab);
        }

        function showAmenities(typeKey) {
            currentType = typeKey;
            currentPage = 1;
            [...tabContainer.querySelectorAll('button')].forEach(btn => btn.classList.remove('active'));
            document.getElementById(`tab-${typeKey}`).classList.add('active');
            const amenities = allAmenities[typeKey] || [];
            renderAmenities(amenities, currentPage);
        }

        function renderAmenities(amenities, page = 1) {
            amenitiesContainer.innerHTML = '';
            const start = 0;
            const end = page * 6;
            const visible = amenities.slice(start, end);
            
            if (!visible.length) {
                amenitiesContainer.innerHTML = `<p class="text-muted">No results found.</p>`;
                showMoreContainer.style.display = 'none';
                return;
            }

            // Find nearest for badge
            const nearestDistance = Math.min(...visible.map(p => p.distanceValue));

            visible.forEach(place => {
                const photoUrl = place.photo || '{{ asset("images/default-amenity.jpg") }}';
                const mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(place.name + ' ' + place.vicinity)}`;
                const isNearest = place.distanceValue === nearestDistance;
                const hasPhoto = !!place.photo;
                const overlay = !hasPhoto ? `<div class="position-absolute w-100 h-100 top-0 start-0 bg-light bg-opacity-75 d-flex align-items-center justify-content-center text-muted">No Image</div>` : '';

                let ratingHtml = '';
                if (place.rating) {
                    const fullStars = Math.floor(place.rating);
                    const halfStar = place.rating % 1 >= 0.5;
                    ratingHtml = `<p class="small text-muted mb-0">`;
                    for (let i = 0; i < fullStars; i++) ratingHtml += '⭐';
                    if (halfStar) ratingHtml += '½';
                    ratingHtml += ` (${place.rating.toFixed(1)})</p>`;
                }

                const card = document.createElement('div');
                card.className = 'col';
                card.innerHTML = `
                    <a href="${mapsUrl}" target="_blank" class="text-decoration-none text-dark">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="ratio ratio-16x9 position-relative">
                                <img src="${photoUrl}" 
                                     onerror="this.onerror=null; this.src='{{ asset('images/default-amenity.jpg') }}';"
                                     class="card-img-top" style="object-fit: cover;">
                                ${overlay}
                            </div>
                            <div class="card-body">
                                <h6 class="card-title mb-1">${place.name}
                                    ${isNearest ? '<span class="badge bg-success ms-1">Nearest</span>' : ''}
                                </h6>
                                <p class="small text-muted mb-1">${place.vicinity}</p>
                                <p class="small text-muted mb-1"><i class="bi bi-geo-alt me-1"></i>${place.distance}</p>
                                ${ratingHtml}
                            </div>
                        </div>
                    </a>`;
                amenitiesContainer.appendChild(card);
            });

            showMoreContainer.style.display = (amenities.length > end) ? 'block' : 'none';
        }

        showMoreBtn.addEventListener('click', () => {
            currentPage++;
            renderAmenities(allAmenities[currentType], currentPage);
        });

        travelModeSelect.addEventListener('change', () => {
            allAmenities = {};
            amenitiesContainer.innerHTML = `<p class="text-muted">Refreshing results...</p>`;
            tabContainer.innerHTML = '';
            loadAmenities();
            
            // Auto re-calc route if destination exists
            const destination = document.getElementById("travel-destination").value.trim();
            if (destination) estimateCustomCommute();
        });

        // --- Logic: Load Amenities + Distance ---
        function loadAmenities() {
            amenityTypes.forEach((type, index) => {
                service.nearbySearch({
                    location: propertyLocation,
                    radius: 1500,
                    type: type.key
                }, (results, status) => {
                    if (status === google.maps.places.PlacesServiceStatus.OK && results.length > 0) {
                        
                        // Optimize: Only calc distance for top 10 to save API quota
                        const topResults = results.slice(0, 10);
                        const destinations = topResults.map(p => p.geometry.location);
                        const mode = travelModeSelect.value;

                        distanceService.getDistanceMatrix({
                            origins: [propertyLocation],
                            destinations: destinations,
                            travelMode: google.maps.TravelMode[mode],
                            unitSystem: google.maps.UnitSystem.METRIC,
                        }, (response, distStatus) => {
                            
                            const processed = topResults.map((place, i) => {
                                let distText = 'N/A';
                                let distValue = 999999;
                                
                                if (distStatus === 'OK' && response.rows[0].elements[i].status === 'OK') {
                                    distText = response.rows[0].elements[i].distance.text;
                                    distValue = response.rows[0].elements[i].distance.value;
                                }

                                let photo = null;
                                try {
                                    if (place.photos && place.photos.length > 0) {
                                        photo = place.photos[0].getUrl({ maxWidth: 400 });
                                    }
                                } catch (e) { photo = null; }

                                return {
                                    name: place.name,
                                    vicinity: place.vicinity || '',
                                    distance: distText,
                                    distanceValue: distValue,
                                    photo: photo,
                                    rating: place.rating || null
                                };
                            });

                            // Sort by closest distance
                            processed.sort((a, b) => a.distanceValue - b.distanceValue);
                            
                            allAmenities[type.key] = processed;
                            createTab(type, index);
                            
                            // Show first tab results immediately
                            if (index === 0) showAmenities(type.key);
                        });
                    }
                });
            });
        }

        // --- Logic: Estimate Commute ---
        window.estimateCustomCommute = function() {
            const input = document.getElementById("travel-destination");
            const result = document.getElementById("travel-result");
            const destination = input.value.trim();

            if (!destination) {
                result.innerText = "Please enter a destination.";
                return;
            }

            const mode = travelModeSelect.value || "DRIVING";

            directionsService.route({
                origin: propertyLocation,
                destination: destination,
                travelMode: google.maps.TravelMode[mode]
            }, (response, status) => {
                if (status === "OK") {
                    directionsRenderer.setDirections(response);
                    const leg = response.routes[0].legs[0];
                    result.innerHTML = `
                        <div class="border rounded p-3 bg-light shadow-sm">
                            <div class="mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <strong>To:</strong> ${destination}</div>
                            <div class="mb-1"><i class="bi bi-signpost-2-fill text-success me-1"></i> <strong>Distance:</strong> ${leg.distance.text}</div>
                            <div><i class="bi bi-clock-fill text-warning me-1"></i> <strong>Time:</strong> ${leg.duration.text}</div>
                        </div>
                    `;
                } else {
                    result.innerText = "Could not find route.";
                }
            });
        };

        // --- Logic: Lazy Load & Autocomplete ---
        
        // 1. Lazy load when scrolled into view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    loadAmenities();
                    observer.disconnect();
                }
            });
        });
        const mapEl = document.getElementById('map');
        if(mapEl) observer.observe(mapEl);

        // 2. Autocomplete for destination input
        const input = document.getElementById('travel-destination');
        if (input) {
            const autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['geocode'],
                componentRestrictions: { country: 'my' }
            });
            autocomplete.addListener('place_changed', () => {
                const place = autocomplete.getPlace();
                if (place.geometry) {
                    estimateCustomCommute();
                }
            });
        }
    }; // End of initMap
    </script>

@endif