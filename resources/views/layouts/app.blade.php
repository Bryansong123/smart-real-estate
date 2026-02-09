<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Smart Real Estate')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://aframe.io/releases/1.4.2/aframe.min.js"></script>

    <!-- PhotoSwipe CSS -->
    <link rel="stylesheet" href="https://unpkg.com/photoswipe@5/dist/photoswipe.css" />

    <!-- PhotoSwipe JS -->
    <script src="https://unpkg.com/photoswipe@5/dist/photoswipe-lightbox.esm.min.js" type="module"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Google Maps JavaScript API (with Distance Matrix support) -->
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBaHxukSE_vtfhq_9HGAG83RLxi_61Bupk&libraries=places">
    </script>




    @stack('styles')

    <style>
        .navbar-brand { font-weight: 700; font-size: 1.5rem; }
        .nav-link.active, .nav-link:hover {
            color: #0d6efd !important;
            font-weight: 500;
        }

        .property-card {
            height: 100%; display: flex; flex-direction: column;
        }
        .property-card .card-img-top {
            height: 280px; object-fit: cover;
        }
        .property-card .card-body {
            flex-grow: 1; display: flex; flex-direction: column;
        }
        .property-card .card-title { min-height: 3rem; }
        .property-card .btn { margin-top: auto; }
        .property-card:hover {
            transform: scale(1.015);
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            transition: 0.2s ease-in-out;
        }

        #wishlist-btn {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #amenity-tabs .nav-link {
            color: #0d6efd;
            background-color: white;
            border: 1px solid #dee2e6;
            min-width: 120px;                /* 👈 Ensure consistent width */
            text-align: center;              /* 👈 Center icon + label */
            white-space: nowrap;             /* 👈 Prevent text wrapping */
            flex-shrink: 0;                  /* 👈 Prevent shrinking in scroll */
        }

        #amenity-tabs .nav-link.active {
            background-color: #0d6efd;
            color: white !important;
        }

        #amenity-tabs .nav-item {
            flex: 0 0 auto;                  /* 👈 Needed for scrollable pills */
        }

        #amenity-tabs::-webkit-scrollbar {
            height: 5px;
        }
        #amenity-tabs::-webkit-scrollbar-thumb {
            background-color: #ced4da;
            border-radius: 3px;
        }
        #chatbot-popup {
            transition: all 0.3s ease-in-out;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        #chatbot-popup .btn-light:hover {
            background-color: #f8d7da;
            color: #842029;
        }

        #chatbot-popup .btn-primary:hover {
            background-color: #0056b3;
        }

         .chat-bubble {
        max-width: 85%;
        margin-bottom: 8px;
        padding: 8px 12px;
        border-radius: 12px;
        clear: both;
        word-wrap: break-word;
        white-space: pre-wrap;
        line-height: 1.4;
    }

    .chat-bubble.user {
        background-color: #d1e7dd;
        color: #0f5132;
        align-self: flex-end;
        margin-left: auto;
        border-top-right-radius: 0;
    }

    .chat-bubble.ai {
        background-color: #f8f9fa;
        color: #212529;
        align-self: flex-start;
        margin-right: auto;
        border-top-left-radius: 0;
        border: 1px solid #dee2e6;
    }

    .chat-bubble {
    animation: fadeIn 0.3s ease-in;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

        


        .footer-link { color: #333; text-decoration: none; }
        .footer-link:hover { text-decoration: underline; color: #0d6efd; }

        footer h5, footer h6 { font-weight: 600; }
        footer p, footer li { font-size: 0.95rem; }

        .sticky-footer {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            z-index: 1050;
            background-color: #fff;
            border-top: 1px solid #dee2e6;
        }

        @media (max-width: 576px) {
            .floating-chatbot {
                margin-bottom: 110px !important;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand text-primary pb-2" href="{{ url('/') }}">SmartRealEstate</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
            <!-- Left-side nav items -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('buy') ? 'active' : '' }}" href="{{ route('properties.buy') }}">Buy</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('rent') ? 'active' : '' }}" href="{{ route('properties.rent') }}">Rent</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('wishlist') ? 'active' : '' }}" href="{{ route('wishlist.index') }}">Wishlist</a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('properties/upload') ? 'active' : '' }}" href="{{ route('property.upload') }}">
                            <i class="bi bi-plus-circle me-1"></i>Post Property
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('my-listings') ? 'active' : '' }}" href="{{ route('property.my') }}">
                            <i class="bi bi-person-lines-fill me-1"></i>My Listings
                        </a>
                    </li>
                @endauth
            </ul>

            <!-- Right-side auth buttons -->
            <ul class="navbar-nav d-flex align-items-center">
                @auth
                    <li class="nav-item me-2">
                        <span class="nav-link">Hi, {{ Auth::user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item me-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>


<!-- Page Content -->
<main class="{{ request()->is('/') ? '' : 'py-4' }}">
    @if (request()->is('/'))
        @yield('content')
    @else
        <div class="container">
            @yield('content')
        </div>
    @endif
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>

@stack('scripts')

<!-- Floating Post Button (Mobile only) -->
@auth
<a href="{{ route('property.upload') }}"

   class="btn btn-success position-fixed bottom-0 end-0 m-4 shadow-lg rounded-pill px-4 py-2 d-md-none"
   style="z-index: 1050;">
    <i class="bi bi-plus-circle me-1"></i> Post
</a>
@endauth

<!-- Footer -->
<footer class="bg-white text-dark border-top pt-5 pb-4 mt-0">
    <div class="container">
        <div class="row text-center text-md-start">
            <div class="col-md-4 mb-4 px-3">
                <h5 class="text-primary fw-bold">SmartRealEstate</h5>
                <p class="small text-muted" style="max-width: 320px;">
                    Discover your dream home with ease. Powered by intelligent tools and real-time listings in Malaysia.
                </p>
            </div>

            <div class="col-md-4 mb-4 px-3">
                <h6 class="fw-semibold">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ url('/') }}" class="footer-link"><i class="bi bi-house-door me-2"></i>Home</a></li>
                    <li><a href="{{ route('properties.index') }}" class="footer-link"><i class="bi bi-building me-2"></i>Browse Properties</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="footer-link"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                    <li><a href="{{ route('chatbot.page') }}" class="footer-link"><i class="bi bi-robot me-2"></i>AI Assistant</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4 px-3">
                <h6 class="fw-semibold">Contact</h6>
                <p class="small mb-1"><i class="bi bi-envelope me-2"></i>support@smartestate.my</p>
                <p class="small"><i class="bi bi-telephone me-2"></i>+60 12-345 6789</p>
            </div>
        </div>

        <hr class="mt-4 border-secondary">
        <div class="text-center small text-muted">
            &copy; {{ date('Y') }} SmartRealEstate. All rights reserved.
        </div>
    </div>
</footer>

</body>
</html>
