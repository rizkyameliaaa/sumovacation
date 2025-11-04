<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sumovacation Tour</title>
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
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }
        }

        /* About Section */
        .about {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 60px 80px;
            background-color: #f2f4f8;
            gap: 40px;
            flex-wrap: wrap;
        }

        .about-text {
            flex: 1 1 350px;
        }

        .about-text h2 {
            font-size: 28px;
            color: #002366;
            margin-bottom: 15px;
        }

        .about-text p {
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .about-text a {
            background-color: #002366;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 10px;
        }

        .about-text a:hover {
            background-color: #0039a6;
        }

        .about img {
            flex: 1 1 300px;
            width: 100%;
            max-width: 500px;
            border-radius: 10px;
        }

        /* Rekomendasi */
        .rekomendasi {
            text-align: center;
            padding: 60px 80px;
        }

        .rekomendasi h2 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        .rekomendasi p {
            color: #666;
            margin-bottom: 40px;
        }

        .destinasi {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .destinasi .box {
            width: 250px;
            height: 200px;
            background-color: #ddd;
            border-radius: 10px;
        }

        /* Review */
        .review {
            background-color: white;
            padding: 60px 80px;
        }

        .review h2 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 40px;
        }

        .review-container {
            display: flex;
            justify-content: space-around;
            gap: 20px;
            flex-wrap: wrap;
        }

        .review-card {
            background-color: #f5f7fa;
            padding: 20px;
            border-radius: 10px;
            width: 30%;
            min-width: 250px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .review-card h4 {
            color: #002366;
            font-size: 16px;
        }

        .review-card p {
            font-size: 14px;
            margin-top: 8px;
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

        @media (max-width: 768px) {
            .about, .rekomendasi, .review, footer {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
            footer {
                flex-direction: column;
                align-items: flex-start;
            }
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


    <!-- About -->
    <section class="about">
        <div class="about-text">
            <h2>Halaman Private trip</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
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
