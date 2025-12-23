<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phone MiniShop - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @yield('styles')
    <style>
        :root {
            --primary-color: #1e293b;
            --secondary-color: #1e293b;
            --accent-color: #ec4899;
            --dark-bg: #1e293b;
            --light-bg: #f8fafc;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--light-bg);
        }

        .navbar-modern {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .nav-link {
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            transform: translateY(-2px);
        }

        .cart-badge, .wishlist-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background: var(--accent-color);
            border-radius: 50%;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .card-modern {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .product-img {
            height: 280px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .card-modern:hover .product-img {
            transform: scale(1.05);
        }

        .btn-modern {
            border-radius: 10px;
            padding: 0.625rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary-modern {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
        }

        .btn-primary-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--accent-color) 0%, #f43f5e 100%);
            color: white;
        }

        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(236, 72, 153, 0.4);
            color: white;
        }

        .alert-modern {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            animation: slideInDown 0.5s ease;
        }

        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .price-badge {
            background: linear-gradient(135deg, var(--accent-color) 0%, #f43f5e 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            display: inline-block;
        }

        .discount-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ef4444;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 700;
            z-index: 10;
        }

        .stock-badge {
            background: #10b981;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .footer-modern {
            background: var(--dark-bg);
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 5rem;
        }

        .wishlist-btn {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            z-index: 10;
        }

        .wishlist-btn:hover {
            background: var(--accent-color);
            color: white;
            transform: scale(1.1);
        }

        .wishlist-btn.active {
            background: var(--accent-color);
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-modern">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-mobile-alt me-2"></i>Phone MiniShop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('home') }}">
                            <i class="fas fa-home me-1 text-white"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('shop') }}">
                            <i class="fas fa-store me-1 text-white"></i> Shop
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('about') }}">
                            <i class="fas fa-info-circle me-1 text-white"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white  " href="{{ route('contact') }}">
                            <i class="fas fa-envelope me-1 text-white"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('track.order') }}">
                            <i class="fas fa-shipping-fast me-1 text-white"></i> Track Order
                        </a>
                    </li>
                    <li class="nav-item position-relative">
                        <a class="nav-link text-white" href="{{ route('wishlist.index') }}">
                            <i class="fas fa-heart me-1 text-white"></i> Wishlist
                            @php
                                $wishlistCount = \App\Models\Wishlist::where('session_id', session('wishlist_session_id', ''))->count();
                            @endphp
                            @if($wishlistCount > 0)
                                <span class="wishlist-badge">{{ $wishlistCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item position-relative">
                        <a class="nav-link text-white" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-cart me-1 text-white"></i> Cart
                            @if(session('cart') && count(session('cart')) > 0)
                                <span class="cart-badge">{{ count(session('cart')) }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-modern alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-modern alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-modern alert-dismissible fade show">
                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="footer-modern">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-mobile-alt me-2"></i>Phone MiniShop</h5>
                    <p class="text-white">Your trusted phone store with the latest smartphones and accessories.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="text-white text-decoration-none">Shop</a></li>
                        <li><a href="{{ route('about') }}" class="text-white text-decoration-none">About</a></li>
                        <li><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Info</h5>
                    <p class="text-white mb-1"><i class="fas fa-map-marker-alt me-2"></i>123 Street, Phnom Penh</p>
                    <p class="text-white mb-1"><i class="fas fa-phone me-2"></i>+855 12 345 678</p>
                    <p class="text-white mb-0"><i class="fas fa-envelope me-2"></i>info@phoneminishop.com</p>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="row">
                <div class="col text-center">
                    <p class="mb-0">&copy; 2025 Phone MiniShop. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
