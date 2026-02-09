{{-- Property Detail Section --}}
<div class="mb-4 position-relative" style="padding-right: 60px;"> {{-- gives space for heart icon --}}
    <div>
        <h2 class="fw-bold mb-1">{{ $property->title }}</h2>
        <p class="text-muted">{{ $property->location }}</p>
        <p class="fs-4 text-success fw-semibold">RM {{ number_format($property->price, 2) }}</p>
    </div>

    {{-- Save to Wishlist --}}
    <div 
        class="position-absolute top-0 end-0 mt-1 me-1"
        style="z-index: 10;"
    >
        <button 
            id="wishlist-btn" 
            class="btn border-0 p-0 bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" 
            style="width: 44px; height: 44px;" 
            data-property-id="{{ $property->id }}" 
            aria-label="Add to wishlist"
        >
            <i id="wishlist-icon" class="bi {{ $isWishlisted ? 'bi-heart-fill text-danger' : 'bi-heart' }} fs-4"></i>
        </button>
    </div>
</div>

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