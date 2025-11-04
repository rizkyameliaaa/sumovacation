<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preferensi Rekomendasi - SumoVacation</title>
    <link href="{{asset('admin_asset/css/welcome.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .preferences-container {
            max-width: 800px;
            margin: 80px auto 40px;
            padding: 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .preferences-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .preferences-header h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .preferences-header p {
            color: #666;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 30px;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
            font-size: 16px;
        }
        
        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .checkbox-item:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }
        
        .checkbox-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            cursor: pointer;
        }
        
        .checkbox-item input[type="checkbox"]:checked + span {
            color: #667eea;
            font-weight: 600;
        }
        
        .radio-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .radio-item {
            flex: 1;
            min-width: 150px;
        }
        
        .radio-item input[type="radio"] {
            display: none;
        }
        
        .radio-label {
            display: block;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .radio-item input[type="radio"]:checked + .radio-label {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }
        
        .radio-label:hover {
            border-color: #667eea;
        }
        
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }
        
        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Navbar (copy dari welcome.blade.php) -->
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

    <!-- Form Preferensi -->
    <div class="preferences-container">
        <div class="preferences-header">
            <h1><i class="fas fa-magic"></i> Buat Rekomendasi Personal</h1>
            <p>Ceritakan preferensi liburan Anda untuk mendapatkan rekomendasi destinasi terbaik</p>
        </div>

        <form action="{{ route('customer.recommendations.generate') }}" method="POST">
            @csrf

            <!-- Aktivitas Favorit -->
            <div class="form-group">
                <label><i class="fas fa-hiking"></i> Aktivitas Favorit (Pilih minimal 1)</label>
                <div class="checkbox-group">
                    <label class="checkbox-item">
                        <input type="checkbox" name="activities[]" value="hiking">
                        <span>Hiking</span>
                    </label>
                    <label class="checkbox-item">
                        <input type="checkbox" name="activities[]" value="beach">
                        <span>Pantai</span>
                    </label>
                    <label class="checkbox-item">
                        <input type="checkbox" name="activities[]" value="nature">
                        <span>Alam</span>
                    </label>
                    <label class="checkbox-item">
                        <input type="checkbox" name="activities[]" value="cultural">
                        <span>Budaya</span>
                    </label>
                    <label class="checkbox-item">
                        <input type="checkbox" name="activities[]" value="adventure">
                        <span>Petualangan</span>
                    </label>
                    <label class="checkbox-item">
                        <input type="checkbox" name="activities[]" value="photography">
                        <span>Fotografi</span>
                    </label>
                </div>
                @error('activities')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Waktu Favorit -->
            <div class="form-group">
                <label><i class="fas fa-sun"></i> Waktu Favorit untuk Berkunjung</label>
                <div class="radio-group">
                    <div class="radio-item">
                        <input type="radio" name="preferred_time" value="sunrise" id="sunrise">
                        <label for="sunrise" class="radio-label">
                            <i class="fas fa-sunrise"></i><br>Sunrise
                        </label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" name="preferred_time" value="anytime" id="anytime" checked>
                        <label for="anytime" class="radio-label">
                            <i class="fas fa-clock"></i><br>Kapan Saja
                        </label>
                    </div>
                </div>
            </div>

            <!-- Tingkat Kesulitan -->
            <div class="form-group">
                <label><i class="fas fa-mountain"></i> Tingkat Kesulitan</label>
                <div class="radio-group">
                    <div class="radio-item">
                        <input type="radio" name="difficulty" value="easy" id="easy">
                        <label for="easy" class="radio-label">Mudah</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" name="difficulty" value="moderate" id="moderate" checked>
                        <label for="moderate" class="radio-label">Sedang</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" name="difficulty" value="challenging" id="challenging">
                        <label for="challenging" class="radio-label">Menantang</label>
                    </div>
                </div>
            </div>

            <!-- Tipe Paket -->
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Tipe Paket</label>
                <select name="package_type">
                    <option value="">Semua Tipe</option>
                    <option value="1">Open Trip</option>
                    <option value="2">Private Trip</option>
                </select>
            </div>

            <!-- Budget -->
            <div class="form-group">
                <label><i class="fas fa-wallet"></i> Budget</label>
                <div class="radio-group">
                    <div class="radio-item">
                        <input type="radio" name="budget_range" value="budget" id="budget">
                        <label for="budget" class="radio-label">
                            < Rp 500.000
                        </label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" name="budget_range" value="medium" id="medium" checked>
                        <label for="medium" class="radio-label">
                            Rp 500.000 - 1.000.000
                        </label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" name="budget_range" value="premium" id="premium">
                        <label for="premium" class="radio-label">
                            > Rp 1.000.000
                        </label>
                    </div>
                </div>
                @error('budget_range')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-search"></i> Cari Rekomendasi
            </button>
        </form>
    </div>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            hamburger.classList.toggle('open');
        });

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
    </script>
</body>
</html>