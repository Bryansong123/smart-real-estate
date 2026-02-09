{{-- ✅ Similar Listings Section - Full Width --}}
<h5 class="fw-semibold mt-5 mb-3">Similar Listings</h5>
<section class="similar-properties mb-5">
    @if($similarProperties->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-exclamation-circle display-6 d-block mb-2"></i>
            <p class="mb-0 fs-5">No similar properties available.</p>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @foreach($similarProperties as $similar)
                <div class="col">
                    <a href="{{ route('property.show', $similar->id) }}" class="text-decoration-none text-dark">
                        <div class="card property-card border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative" style="transition: transform 0.3s ease;">
                            
                            {{-- ❤️ Wishlist Toggle --}}
                            @auth
                                <div class="position-absolute top-0 end-0 p-2 z-3">
                                    <button 
                                        type="button"
                                        class="btn btn-light btn-sm rounded-circle shadow toggle-wishlist" 
                                        data-id="{{ $similar->id }}"
                                        style="width: 36px; height: 36px;"
                                        onclick="event.preventDefault(); event.stopPropagation();">
                                        <i class="bi {{ in_array($similar->id, $wishlistIds ?? []) ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
                                    </button>
                                </div>
                            @endauth

                            {{-- Property Image --}}
                            @if(!empty($similar->image) && $similar->image !== 'N/A')
                                <img src="{{ asset('images/' . basename($similar->image)) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/400x300?text=No+Image" class="card-img-top" style="height: 200px; object-fit: cover;">
                            @endif

                            {{-- Property Info --}}
                            <div class="card-body p-4 d-flex flex-column">
                                <h6 class="fw-semibold mb-2" style="min-height: 2.8rem;">{{ $similar->title ?? 'Untitled Property' }}</h6>
                                <p class="small text-muted mb-2"><i class="bi bi-geo-alt-fill"></i> {{ $similar->location ?? 'Unknown' }}</p>

                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    @if(!empty($similar->bedrooms))
                                        <span class="badge rounded-pill bg-light text-dark"><i class="bi bi-house-door"></i> {{ $similar->bedrooms }} Bed</span>
                                    @endif
                                    @if(!empty($similar->bathrooms))
                                        <span class="badge rounded-pill bg-light text-dark"><i class="bi bi-droplet"></i> {{ $similar->bathrooms }} Bath</span>
                                    @endif
                                    @if(!empty($similar->property_type))
                                        <span class="badge rounded-pill bg-secondary">{{ $similar->property_type }}</span>
                                    @endif
                                </div>

                                <div class="mt-auto">
                                    <p class="text-primary fw-bold fs-6 mb-0">
                                        RM{{ number_format((float) filter_var($similar->price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION)) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</section>



<script>
   document.addEventListener("DOMContentLoaded", function () {
    const wishlistBtn = document.getElementById("wishlist-btn");
    const wishlistIcon = document.getElementById("wishlist-icon");

    wishlistBtn.addEventListener("click", function () {
        const propertyId = this.dataset.propertyId;

        fetch(`/wishlist/toggle/${propertyId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'added') {
                wishlistIcon.classList.remove("bi-heart");
                wishlistIcon.classList.add("bi-heart-fill", "text-danger");
            } else if (data.status === 'removed') {
                wishlistIcon.classList.remove("bi-heart-fill", "text-danger");
                wishlistIcon.classList.add("bi-heart");
            }
        })
        .catch(error => {
            console.error("Wishlist error:", error);
        });
    });
});


</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-wishlist').forEach(function (button) {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation(); // Prevent card click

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