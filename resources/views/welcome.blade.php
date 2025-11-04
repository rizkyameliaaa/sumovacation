<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sumovacation Tour</title>
    <link href="{{asset('admin_asset/css/welcome.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
         /* Hero Section */
        .hero {
            width: 100%;
            height: 400px;
            background: url('{{ asset('images/bromooo.jpg') }}') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
            text-align: center;
            padding: 0 20px;
        }

        .hero::after {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.3);
        }

        .hero h1 {
            position: relative;
            z-index: 1;
            font-size: 48px;
            font-weight: bold;
            line-height: 1.3;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }
        }

        /* Recommendation Box Hover Effect */
        .box {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .box:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .box:hover .overlay a {
            background: #ff8555;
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

            {{-- Tombol jika belum login --}}
            @guest
            <div class="auth-buttons">
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            </div>
            @endguest

            {{-- Dropdown Profil jika sudah login --}}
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



    <!-- Hero -->
    <section class="hero">
        <h1>Explore Indonesia with SumoVacation</h1>
    </section>

    <!-- About -->
    <section class="about">
        <div class="about-text">
            <h2>Sumovacation Tour</h2>
            <p>SumoVacation Tour memberikan pengalaman perjalanan terbaik dengan pelayanan profesional dan destinasi yang menakjubkan di seluruh Indonesia.</p>
            <a href="#rekomendasi" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 30px; border-radius: 25px; text-decoration: none; color: white; display: inline-block; font-weight: 500; transition: all 0.3s;">
                <i class="fas fa-compass"></i> Lihat Rekomendasi Wisata
            </a>
        </div>
        <img src="{{ asset('images/nusa-penida.jpg') }}" alt="Wisata Nusa Penida">
    </section>

    <!-- Rekomendasi -->
    <section class="rekomendasi">
        <h2>Rekomendasi Wisata</h2>
        <p>Destinasi paling populer berdasarkan review traveler</p>
        
        <div class="destinasi">
            @forelse($recommendations ?? [] as $product)
            <div class="box">
               
                {{-- Gambar produk --}}
                @if($product->primary_image)
                    <img src="{{ asset('storage/' . $product->primary_image) }}" 
                        alt="{{ $product->product_name }}"
                        style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;">
                @else
                    <img src="{{ asset('images/placeholder.jpg') }}" 
                        alt="{{ $product->product_name }}"
                        style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;">
                @endif
                
                {{-- Overlay dengan info produk --}}
                <div class="overlay">
                    <h3>{{ $product->product_name }}</h3>
                    <p>
                        <span style="color: #ffc107;">⭐ {{ number_format($product->avg_rating ?? 5, 1) }}</span>
                        <span style="color: #888;">({{ $product->total_ratings ?? 0 }} reviews)</span>
                    </p>
                    <p class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    {{-- <a href="{{ route('show.product', $product->id) }}">Lihat Detail</a> --}}
                    <a href="{{ route('product.detail', $product->slug) }}">Lihat Detail</a>
                </div>


            </div>

            @empty
            {{-- Jika belum ada data rekomendasi --}}
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                <i class="fas fa-compass" style="font-size: 64px; color: #ccc; margin-bottom: 20px;"></i>
                <h3 style="color: #666; margin-bottom: 10px;">Belum Ada Rekomendasi</h3>
                <p style="color: #999;">Data rekomendasi akan muncul setelah sistem diaktifkan</p>
            </div>
            @endforelse
        </div>
        
        {{-- Tombol rekomendasi personal (hanya muncul jika sudah login) --}}
        @auth
        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('customer.recommendations.preferences') }}" 
               style="display: inline-block; padding: 15px 35px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 30px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); transition: all 0.3s;">
                <i class="fas fa-magic"></i> Dapatkan Rekomendasi Personal
            </a>
        </div>
        @else
        {{-- Ajakan untuk login (jika belum login) --}}
        <div style="text-align: center; margin-top: 40px; padding: 30px; background: #f8f9fa; border-radius: 15px;">
            <h3 style="color: #333; margin-bottom: 15px; font-size: 20px;">Ingin Rekomendasi yang Lebih Personal?</h3>
            <p style="color: #666; margin-bottom: 20px;">Login sekarang dan dapatkan rekomendasi destinasi sesuai preferensi Anda!</p>
            <div>
                <a href="{{ route('login') }}" 
                   style="display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 25px; margin-right: 10px; font-weight: 500;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="{{ route('register') }}" 
                   style="display: inline-block; padding: 12px 30px; background: #28a745; color: white; text-decoration: none; border-radius: 25px; font-weight: 500;">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            </div>
        </div>
        @endauth
    </section>

    <!-- Review -->
    <section class="review">
        <h2>Sumovacation Tour Review (Based on Google Maps)</h2>
        <div class="review-container">
            <div class="review-card">
                <h4>RIZKI YUNIOR SANTOSA</h4>
                <p>"Choose travel Sumo, comfortable trip, recommended!"</p>
            </div>
            <div class="review-card">
                <h4>niswatul hanifah</h4>
                <p>"Aman banget buat temen² yang mau ikut trip sendiri. Seru banget!"</p>
            </div>
            <div class="review-card">
                <h4>Andi Mustika</h4>
                <p>"Perjalanannya sangat transparan dan menyenangkan, makasih kak!"</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="col">
            <h4>Hubungi Kami</h4>
            <p>Telepon: (031)8705269 / (031)8794741</p>
            <div class="social">
                <a href="#">F</a>
                <a href="#">T</a>
                <a href="#">I</a>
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