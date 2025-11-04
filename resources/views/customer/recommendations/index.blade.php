<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Rekomendasi - SumoVacation</title>
    <link href="{{asset('admin_asset/css/welcome.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .recommendations-container {
            max-width: 1200px;
            margin: 80px auto 40px;
            padding: 20px;
        }
        
        .recommendations-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .recommendations-header h1 {
            color: #333;
            font-size: 36px;
            margin-bottom: 15px;
        }
        
        .destinasi {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .box {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            height: 350px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        
        .box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            padding: 20px;
            color: white;
        }
        
        .overlay h3 {
            font-size: 22px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .overlay a {
            display: inline-block;
            padding: 10px 20px;
            background: #ff6b35;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .overlay a:hover {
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
        <div class="nav-links">
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('opentrip') }}">Opentrip</a></li>
                <li><a href="{{ route('privatetrip') }}">Private Trip</a></li>
            </ul>
        </div>
    </nav>

    <div class="recommendations-container">
        <div class="recommendations-header">
            <h1><i class="fas fa-star"></i> Rekomendasi Untuk Anda</h1>
            <p>Destinasi terbaik berdasarkan preferensi Anda</p>
        </div>

        <div class="destinasi">
            @forelse($recommendations as $product)
            <div class="box">
                @if($product->images && count($product->images) > 0)
                    <img src="{{ asset('storage/' . $product->images[0]->image_path) }}" 
                         alt="{{ $product->product_name }}">
                @endif
                
                <div class="overlay">
                    <h3>{{ $product->product_name }}</h3>
                    
                    @if(isset($product->cbf_score))
                        <p style="font-size: 14px; margin-bottom: 10px;">
                            <span style="color: #4CAF50;">🎯 Match Score: {{ $product->cbf_score }}%</span>
                        </p>
                    @endif
                    
                    <p style="font-size: 18px; font-weight: bold; color: #ff6b35; margin-bottom: 10px;">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                    
                    <a href="{{ route('show.product', $product->id) }}">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                <i class="fas fa-search" style="font-size: 64px; color: #ccc; margin-bottom: 20px;"></i>
                <h3 style="color: #666;">Tidak Ada Rekomendasi</h3>
                <p style="color: #999;">Coba ubah preferensi Anda</p>
                <a href="{{ route('customer.recommendations.preferences') }}" 
                   style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 25px;">
                    Ubah Preferensi
                </a>
            </div>
            @endforelse
        </div>
    </div>
</body>
</html>