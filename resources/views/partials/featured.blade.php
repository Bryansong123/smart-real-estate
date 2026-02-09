<section class="featured">
    <div class="banner-login">
        <p>Sign in to streamline your search</p>
        <a href="/login" class="btn">Sign in or create an account</a>
    </div>
    <h2 class="text-center">Featured Properties</h2>
    
    <div class="filter-tabs">
        <button>All</button>
        <button>Villa</button>
        <button>Apartment</button>
        <button>Office</button>
    </div>

    <div class="property-cards">
        @for ($i = 1; $i <= 6; $i++)
            <div class="property-card">
                <img src="/images/property{{ $i }}.jpg" alt="Property {{ $i }}">
                <div class="info">
                    <h4>Luxury Apartment</h4>
                    <p>$250,000 • 3 Beds • 2 Baths</p>
                </div>
            </div>
        @endfor
    </div>

    <div class="text-center mt-4">
        <a href="/listings" class="btn">See All Listings</a>
    </div>
</section>
