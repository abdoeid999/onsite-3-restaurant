<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Gourmet Haven') }} - Menu</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Font Awesome for social icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 70px; /* Space for fixed navbar */
        }

        /* Fixed Navigation */
        .navbar-custom {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .navbar-brand-custom {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link-custom {
            color: #555;
            text-decoration: none;
            font-weight: 500;
            margin: 0 15px;
            transition: color 0.3s ease;
        }

        .nav-link-custom:hover {
            color: #ffc107;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #ffc107;
            color: #333;
            font-size: 0.7rem;
            height: 18px;
            width: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        /* Header Section */
        .header-section {
            position: relative;
            height: 400px;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                        url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(2px);
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .header-content p {
            font-size: 1.5rem;
            font-weight: 300;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        /* Menu Section */
        .menu-section {
            background-color: #f8f9fa;
            padding: 60px 0;
            min-height: 70vh;
        }

        .menu-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
        }

        .menu-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background-color: #ffc107;
            margin: 15px auto;
        }

        /* Category Filter Buttons */
        .category-filters {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .category-btn {
            padding: 10px 30px;
            border: 2px solid #ddd;
            background-color: #fff;
            color: #666;
            border-radius: 50px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .category-btn:hover,
        .category-btn.active {
            background-color: #333;
            color: #fff;
            border-color: #333;
        }

        /* Meal Cards */
        .meal-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid #f0f0f0;
        }

        .meal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        .meal-image-container {
            width: 100%;
            height: 220px;
            overflow: hidden;
            background-color: #f8f9fa;
            position: relative;
        }

        .meal-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .meal-card:hover .meal-image {
            transform: scale(1.05);
        }

        .meal-card-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .meal-title {
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
            text-transform: lowercase;
        }

        .meal-title::first-letter {
            text-transform: uppercase;
        }

        .meal-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
            flex-grow: 1;
            line-height: 1.5;
            min-height: 40px;
        }

        .meal-price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .meal-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: #333;
        }

        .category-tag {
            background-color: #ffc107;
            color: #333;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .add-to-card-btn {
            width: 100%;
            margin-top: 0;
            padding: 12px;
            background-color: white;
            border: 2px solid #ddd;
            border-radius: 8px;
            color: #333;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .add-to-card-btn:hover {
            background-color: #f8f9fa;
            border-color: #999;
        }

        /* Footer */
        .footer-section {
            background-color: #2c3e50;
            color: white;
            padding: 50px 0 30px;
        }

        .footer-content {
            text-align: center;
        }

        .footer-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .footer-info {
            margin-bottom: 15px;
            color: #bdc3c7;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 25px 0;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background-color: #ffc107;
            color: #333;
            transform: translateY(-3px);
        }

        .footer-copyright {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #95a5a6;
            font-size: 0.9rem;
        }

        .no-meals {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .no-meals i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #ccc;
        }
    </style>
</head>
<body>
    <!-- Fixed Navigation Bar -->
    <nav class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="navbar-brand-custom">
                <i class="bi bi-egg-fried text-warning"></i>
                Gourmet Haven
            </a>
            
            <div class="d-none d-lg-flex align-items-center">
                <a href="#menu" class="nav-link-custom">Menu</a>
                <a href="{{ route('contact') }}" class="nav-link-custom">Contact</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="nav-link-custom">My Orders</a>
                    <a href="{{ route('profile.edit') }}" class="nav-link-custom">Profile</a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="nav-link-custom text-primary">Admin Panel</a>
                    @endif
                @endauth
            </div>

            <div class="d-flex align-items-center gap-3">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-dark me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-warning">Register</a>
                @else
                    <a href="{{ route('cart.index') }}" class="position-relative me-3 text-dark">
                        <i class="bi bi-cart3 fs-4"></i>
                        <span class="cart-count">0</span>
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                    </form>
                @endguest
                
                <!-- Mobile Menu Toggle (Simplified) -->
                <button class="d-lg-none btn btn-link text-dark p-0">
                    <i class="bi bi-list fs-2"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <header class="header-section">
        <div class="header-content">
            <h1>Gourmet Haven</h1>
            <p>Savor the finest culinary creations</p>
        </div>
    </header>

    <!-- Menu Section -->
    <section id="menu" class="menu-section">
        <div class="container">
            <h2 class="menu-title">Our Menu</h2>
            
            <!-- Category Filters -->
            <div class="category-filters">
                <a href="{{ route('home', ['category' => 'all']) }}" 
                   class="category-btn {{ !$selectedCategory || $selectedCategory == 'all' ? 'active' : '' }}">
                    Show All
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('home', ['category' => $category->id]) }}" 
                       class="category-btn {{ $selectedCategory == $category->id ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <!-- Meals Grid -->
            @if(isset($meals) && $meals->count() > 0)
                <div class="row g-4 justify-content-center">
                    @foreach($meals as $meal)
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="meal-card">
                                <div class="meal-image-container">
                                    @if($meal->image)
                                        <img src="{{ asset('storage/' . $meal->image) }}" 
                                             class="meal-image" 
                                             alt="{{ $meal->name }}">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                            <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="meal-card-body">
                                    <h5 class="meal-title">{{ $meal->name }}</h5>
                                    <p class="meal-description">
                                        {{ $meal->description ? Str::limit($meal->description, 80) : 'Delicious meal from our kitchen' }}
                                    </p>
                                    <div class="meal-price-row">
                                        <span class="meal-price">${{ number_format($meal->price, 2) }}</span>
                                        <span class="category-tag">{{ $meal->category->name }}</span>
                                    </div>
                                    <button class="add-to-cart-btn">
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-meals">
                    <i class="bi bi-inbox"></i>
                    <h3>No meals available</h3>
                    <p>Please check back later or try a different category.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer-section">
        <div class="container">
            <div class="footer-content">
                <h3 class="footer-title">Gourmet Haven</h3>
                <p class="footer-info">123 Culinary Street, Foodville</p>
                <p class="footer-info">Open Tuesday - Sunday, 11am - 10pm</p>
                
                <div class="footer-links mb-3">
                    <a href="#menu" class="text-white text-decoration-none mx-2">Menu</a>
                    <a href="{{ route('contact') }}" class="text-white text-decoration-none mx-2">Contact</a>
                    <a href="{{ route('cart.index') }}" class="text-white text-decoration-none mx-2">Cart</a>
                    <a href="{{ route('orders.index') }}" class="text-white text-decoration-none mx-2">Orders</a>
                </div>
                <div class="social-icons">
                    <a href="#" class="social-icon">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-icon">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-icon">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
                
                <p class="footer-copyright">
                    © {{ date('Y') }} Gourmet Haven. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
