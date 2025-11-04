<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->product_name }} - Sumovacation Tour</title>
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
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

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

        /* Header Section */
        .header-section {
            background: linear-gradient(135deg, #002366 0%, #0039a6 100%);
            color: white;
            padding: 40px 60px;
        }

        .header-section h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: -50px auto 60px;
            padding: 0 60px;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }

        /* Left Side - Images & Details */
        .product-images-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .main-image {
            width: 100%;
            height: 450px;
            border-radius: 10px;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .thumbnail-images {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .thumbnail {
            width: 100%;
            height: 150px;
            border-radius: 8px;
            object-fit: cover;
            cursor: pointer;
            border: 3px solid transparent;
            transition: 0.3s;
        }

        .thumbnail:hover {
            border-color: #002366;
            transform: scale(1.05);
        }

        .thumbnail.active {
            border-color: #002366;
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 20px;
            margin: 30px 0 20px;
            border-bottom: 2px solid #e0e0e0;
        }

        .tab {
            padding: 12px 20px;
            cursor: pointer;
            font-weight: 600;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: 0.3s;
        }

        .tab.active {
            color: #002366;
            border-bottom-color: #002366;
        }

        .tab-content {
            display: none;
            padding: 20px 0;
        }

        .tab-content.active {
            display: block;
        }

        .tab-content h3 {
            color: #002366;
            margin-bottom: 15px;
        }

        .tab-content ul {
            list-style: none;
            padding-left: 0;
        }

        .tab-content ul li {
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
        }

        .tab-content ul li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #002366;
            font-weight: bold;
        }

        /* Right Side - Info Card */
        .product-info-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .product-title {
            font-size: 24px;
            font-weight: 700;
            color: #002366;
            margin-bottom: 15px;
        }

        .location-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .location-info i {
            color: #002366;
        }

        .duration {
            color: #666;
            margin-bottom: 20px;
        }

        .price {
            font-size: 32px;
            font-weight: 700;
            color: #002366;
            margin-bottom: 15px;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
        }

        .stars {
            color: #ffa500;
            font-size: 18px;
        }

        .rating-text {
            color: #666;
            font-size: 14px;
        }

        .order-btn {
            width: 100%;
            background-color: #002366;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .order-btn:hover {
            background-color: #0039a6;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,35,102,0.3);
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
        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
            }

            .product-info-card {
                position: static;
            }
        }

        @media (max-width: 768px) {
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
            }

            .nav-links.active {
                display: flex;
            }

            nav ul {
                flex-direction: column;
            }

            .main-content {
                padding: 0 25px;
            }

            .thumbnail-images {
                grid-template-columns: repeat(2, 1fr);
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

    <!-- Header -->
    <section class="header-section">
        <h1>Detail Paket Wisata</h1>
    </section>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Left Side - Images & Details -->
        <div class="product-images-section">
            @php
                $allImages = $product->getAllImages();
                $mainImage = !empty($allImages) ? $allImages[0]['path'] : 'images/placeholder.jpg';
            @endphp

            <!-- Main Image -->
            <img src="{{ asset('storage/' . $mainImage) }}" alt="{{ $product->product_name }}" class="main-image" id="mainImage">

            <!-- Thumbnail Images -->
            <div class="thumbnail-images">
                @if(!empty($allImages))
                    @foreach($allImages as $index => $image)
                        <img src="{{ asset('storage/' . $image['path']) }}" 
                             alt="Thumbnail {{ $index + 1 }}" 
                             class="thumbnail {{ $index === 0 ? 'active' : '' }}"
                             onclick="changeImage(this)">
                    @endforeach
                    
                    {{-- Jika gambar kurang dari 4, tampilkan gambar yang sama untuk mengisi slot --}}
                    @if(count($allImages) < 4)
                        @for($i = count($allImages); $i < 4; $i++)
                            <img src="{{ asset('storage/' . $allImages[0]['path']) }}" 
                                 alt="Thumbnail {{ $i + 1 }}" 
                                 class="thumbnail"
                                 onclick="changeImage(this)">
                        @endfor
                    @endif
                @else
                    {{-- Jika tidak ada gambar sama sekali --}}
                    @for($i = 0; $i < 4; $i++)
                        <img src="{{ asset('images/placeholder.jpg') }}" 
                             alt="Placeholder" 
                             class="thumbnail">
                    @endfor
                @endif
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <div class="tab active" onclick="switchTab(event, 'deskripsi')">Deskripsi</div>
                <div class="tab" onclick="switchTab(event, 'itenary')">Itenary</div>
                <div class="tab" onclick="switchTab(event, 'meeting')">Meeting Point</div>
            </div>

            <!-- Tab Content -->
            <div id="deskripsi" class="tab-content active">
                <h3>Deskripsi Paket Wisata</h3>
                <p>{{ $product->description ?? 'Deskripsi belum tersedia.' }}</p>
                
                @if($product->description)
                <ul>
                    <li>Pengalaman wisata yang tak terlupakan</li>
                    <li>Pemandu wisata profesional</li>
                    <li>Fasilitas lengkap dan nyaman</li>
                    <li>Harga terjangkau</li>
                </ul>
                @endif
            </div>

            <div id="itenary" class="tab-content">
                <h3>Itenary Perjalanan</h3>
                <p>Detail itenary akan disesuaikan dengan durasi paket yang dipilih.</p>
                <ul>
                    <li>Hari 1: Penjemputan dan perjalanan ke destinasi</li>
                    <li>Hari 2: Eksplorasi objek wisata utama</li>
                    <li>Hari 3: Kembali ke titik awal (jika applicable)</li>
                </ul>
            </div>

            <div id="meeting" class="tab-content">
                <h3>Meeting Point</h3>
                <p>Meeting point akan dikonfirmasi H-1 sebelum keberangkatan.</p>
                <ul>
                    <li>Lokasi: Akan dikonfirmasi via WhatsApp group</li>
                    <li>Waktu: Pukul 06:00 WIB (sesuai jadwal)</li>
                    <li>Harap datang 15 menit sebelum waktu keberangkatan</li>
                </ul>
            </div>
        </div>

        <!-- Right Side - Info Card -->
        <div class="product-info-card">
            <h2 class="product-title">{{ $product->product_name }}</h2>

            <div class="location-info">
                <i class="fas fa-map-marker-alt"></i>
                <span>{{ $product->category->category_name ?? 'Destinasi Wisata' }}</span>
            </div>

            <p class="duration">{{ $product->seat_quantity }} Hari Trip</p>

            <div class="price">
                Rp. {{ number_format($product->price, 0, ',', '.') }}
            </div>

            <div class="rating">
                <div class="stars">
                    @php
                        $avgRating = $product->averageRating() ?? 0;
                        $fullStars = floor($avgRating);
                        $halfStar = ($avgRating - $fullStars) >= 0.5;
                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                    @endphp

                    @for($i = 0; $i < $fullStars; $i++)
                        <i class="fas fa-star"></i>
                    @endfor

                    @if($halfStar)
                        <i class="fas fa-star-half-alt"></i>
                    @endif

                    @for($i = 0; $i < $emptyStars; $i++)
                        <i class="far fa-star"></i>
                    @endfor
                </div>
                <span class="rating-text">
                    {{ number_format($avgRating, 1) }} ({{ $product->totalRatings() }} reviews)
                </span>
            </div>

            <button class="order-btn">
                <i class="fas fa-shopping-cart"></i>
                Pesan Sekarang
            </button>
        </div>
    </div>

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
        // Hamburger Menu
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Profile Dropdown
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

        // Change Main Image
        function changeImage(thumbnail) {
            const mainImage = document.getElementById('mainImage');
            mainImage.src = thumbnail.src;
            
            // Remove active class from all thumbnails
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            
            // Add active class to clicked thumbnail
            thumbnail.classList.add('active');
        }

        // Switch Tabs
        function switchTab(event, tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.currentTarget.classList.add('active');
        }
    </script>

</body>
</html>