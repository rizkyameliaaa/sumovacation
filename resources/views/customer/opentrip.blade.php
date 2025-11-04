<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opentrip - Sumovacation Tour</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fc;
            color: #333;
        }

        /* Navbar */
        nav {
            background-color: #002366;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 60px;
            position: relative;
            z-index: 10;
        }

        nav .logo img {
            height: 50px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
            align-items: center;
        }

        nav ul li a {
            text-decoration: none;
            color: white;
            font-weight: 500;
            transition: 0.3s;
        }

        nav ul li a:hover {
            text-decoration: underline;
        }

        .auth-buttons {
            display: flex;
            gap: 10px;
        }

        .auth-buttons a {
            background-color: white;
            color: #002366;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .auth-buttons a:hover {
            background-color: #0039a6;
            color: white;
        }

        /* Hamburger Button */
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
        }

        .hamburger span {
            height: 3px;
            width: 25px;
            background-color: white;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        /* Mobile Menu */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        /* Profil dropdown */
        .profile-dropdown {
            position: relative;
            display: flex;
            align-items: center;
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid white;
        }

        .profile-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 55px;
            right: 0;
            background-color: white;
            color: #333;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            min-width: 180px;
            z-index: 100;
        }

        .dropdown-menu a,
        .dropdown-menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            text-decoration: none;
            color: #333;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background-color: #f2f4f8;
        }

        .dropdown-menu i {
            font-size: 16px;
            color: #002366;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #002366 0%, #0039a6 100%);
            color: white;
            text-align: center;
            padding: 80px 20px;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .hero .btn {
            background-color: white;
            color: #002366;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
        }

        .hero .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Product Section */
        .products-section {
            padding: 60px 80px;
        }

        .products-section h2 {
            text-align: center;
            font-size: 32px;
            margin-bottom: 40px;
            color: #002366;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background-color: #e0e0e0;
        }

        .product-content {
            padding: 20px;
        }

        .product-badges {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .badge {
            background-color: #002366;
            color: white;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge.date {
            background-color: #0039a6;
        }

        .product-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #002366;
        }

        .product-location {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            color: #666;
            margin-bottom: 12px;
        }

        .product-location i {
            color: #002366;
        }

        .product-price {
            font-size: 22px;
            font-weight: 700;
            color: #002366;
            margin-bottom: 12px;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .stars {
            color: #ffa500;
            display: flex;
            gap: 2px;
        }

        .rating-text {
            color: #666;
            margin-left: 5px;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }

        .view-detail-btn {
            background-color: #002366;
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .view-detail-btn:hover {
            background-color: #0039a6;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 24px;
            color: #666;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #999;
        }

        /* Footer */
        footer {
            background-color: #002366;
            color: white;
            padding: 40px 80px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
        }

        footer .col {
            flex: 1 1 200px;
        }

        footer h4 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        footer p, footer a {
            font-size: 13px;
            color: white;
            text-decoration: none;
            display: block;
            margin-bottom: 5px;
        }

        footer a:hover {
            text-decoration: underline;
        }

        .social {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .social a {
            color: white;
            font-size: 20px;
        }

        /* Responsive */
        @media (max-width: 900px) {
            nav {
                padding: 15px 25px;
            }

            .hamburger {
                display: flex;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background-color: #002366;
                flex-direction: column;
                align-items: center;
                gap: 15px;
                padding: 20px 0;
                border-top: 1px solid rgba(255, 255, 255, 0.2);
            }

            .nav-links.active {
                display: flex;
            }

            nav ul {
                flex-direction: column;
                gap: 15px;
            }

            .auth-buttons {
                flex-direction: column;
                width: 80%;
                align-items: center;
            }

            .auth-buttons a {
                width: 100%;
                text-align: center;
            }

            .products-section {
                padding: 40px 30px;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }

            footer {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav>
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>

        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="nav-links" id="navLinks">
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('opentrip') }}">Opentrip</a></li>
                <li><a href="{{ route('privatetrip') }}">Private Trip</a></li>
                <li><a href="#contact">Hubungi Kami</a></li>
            </ul>

            @guest
            <div class="auth-buttons">
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            </div>
            @endguest

            @auth
            <div class="profile-dropdown">
                <div class="profile-icon" id="profileIcon">
                    <img src="{{ asset('images/user.png') }}" alt="User Profile">
                </div>
                <div class="dropdown-menu" id="dropdownMenu">
                    <a href="{{ route('profile') }}"><i class="fas fa-user"></i> Profile</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                </div>
            </div>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Jadwal Opentrip Terdekat</h1>
        <p>Temukan Liburan Impianmu</p>
        <a href="#products" class="btn">Jelajahi Paket</a>
    </section>

    <!-- Products Section -->
    <section class="products-section" id="products">
        <h2>Jadwal Opentrip SumoVacation</h2>

        @if($products->count() > 0)
        <div class="products-grid">
            @foreach($products as $product)
            <div class="product-card" onclick="window.location='{{ route('product.detail', $product->slug) }}'">
                {{-- Product Image --}}
                @if($product->images->count() > 0)
                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                         alt="{{ $product->product_name }}" 
                         class="product-image">
                @else
                    <img src="{{ asset('images/placeholder.jpg') }}" 
                         alt="{{ $product->product_name }}" 
                         class="product-image">
                @endif

                <div class="product-content">
                    {{-- Badges --}}
                    <div class="product-badges">
                        <span class="badge date">
                            <i class="far fa-calendar"></i> 
                            {{ \Carbon\Carbon::parse($product->created_at)->format('d M Y') }}
                        </span>
                        <span class="badge">
                            <i class="fas fa-users"></i> 
                            {{ $product->seat_quantity }} Hari
                        </span>
                    </div>

                    {{-- Product Title --}}
                    <h3 class="product-title">{{ $product->product_name }}</h3>

                    {{-- Location --}}
                    <div class="product-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $product->category->name ?? 'Destinasi Wisata' }}</span>
                    </div>

                    {{-- Price --}}
                    <div class="product-price">
                        Rp. {{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    {{-- Rating --}}
                    <div class="product-rating">
                        <div class="stars">
                            @php
                                $avgRating = $product->avg_rating ?? 0;
                                $fullStars = floor($avgRating);
                                $halfStar = ($avgRating - $fullStars) >= 0.5;
                                $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                            @endphp

                            {{-- Full Stars --}}
                            @for($i = 0; $i < $fullStars; $i++)
                                <i class="fas fa-star"></i>
                            @endfor

                            {{-- Half Star --}}
                            @if($halfStar)
                                <i class="fas fa-star-half-alt"></i>
                            @endif

                            {{-- Empty Stars --}}
                            @for($i = 0; $i < $emptyStars; $i++)
                                <i class="far fa-star"></i>
                            @endfor
                        </div>
                        <span class="rating-text">
                            {{ number_format($avgRating, 1) }} ({{ $product->total_ratings ?? 0 }})
                        </span>
                    </div>

                    {{-- Footer --}}
                    <div class="product-footer">
                        <span style="color: #666; font-size: 13px;">
                            <i class="fas fa-eye"></i> {{ $product->views ?? 0 }} views
                        </span>
                        <a href="{{ route('product.detail', $product->slug) }}" class="view-detail-btn">
                            Lihat Detail <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        {{-- Empty State --}}
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Belum Ada Paket Tersedia</h3>
            <p>Mohon cek kembali nanti untuk paket-paket menarik kami</p>
        </div>
        @endif
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="col">
            <h4>Hubungi Kami</h4>
            <p>Telepon: (031)8705269 / (031)8794741</p>
            <div class="social">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <div class="col">
            <h4>Unit Pelaksana Teknis</h4>
            <p>UPT - TIK</p>
            <p>UPT - Perpustakaan</p>
            <p>UPT - PKK</p>
        </div>
        <div class="col">
            <h4>Lembaga & Biro</h4>
            <p>LPPM</p>
            <p>Biro Umum & Keuangan</p>
            <p>Biro Kemahasiswaan</p>
        </div>
        <div class="col">
            <h4>Alamat Kami</h4>
            <p>Surabaya, Jawa Timur</p>
        </div>
    </footer>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            hamburger.classList.toggle('open');
        });

        document.addEventListener("DOMContentLoaded", function() {
            const profileIcon = document.getElementById("profileIcon");
            const dropdownMenu = document.getElementById("dropdownMenu");

            if (profileIcon) {
                profileIcon.addEventListener("click", () => {
                    dropdownMenu.style.display =
                        dropdownMenu.style.display === "block" ? "none" : "block";
                });

                window.addEventListener("click", (e) => {
                    if (!profileIcon.contains(e.target) && !dropdownMenu.contains(e.target)) {
                        dropdownMenu.style.display = "none";
                    }
                });
            }
        });
    </script>

</body>
</html>