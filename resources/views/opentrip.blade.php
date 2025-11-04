<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opentrip - Sumovacation Tour</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{asset('css/opentrip.css')}}" rel="stylesheet">
    <style>
        .hero {
            background: url('{{ asset('images/bromooo.JPG') }}') no-repeat center center/cover;
            color: white;
            text-align: center;
            padding: 120px 20px;
            position: relative;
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
            <div class="product-card" onclick="window.location='#'">
                {{-- Product Image --}}
                @if($product->primary_image)
                    <img src="{{ asset('storage/' . $product->primary_image) }}" 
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
                        {{-- <a href="{{ route('product.detail', $product->slug) }}" class="view-detail-btn">
                            Lihat Detail <i class="fas fa-arrow-right"></i>
                        </a> --}}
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