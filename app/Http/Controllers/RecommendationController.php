<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\UserPreference;

class RecommendationController extends Controller
{
    /**
     * Halaman awal - Rekomendasi berdasarkan popularitas
     */
    public function homeRecommendations()
    {
        // Ambil data rating dengan JOIN ke products
        $popularDestinations = Rating::join('products', 'ratings.product_id', '=', 'products.id')
            ->select(
                'products.product_name as wisata',
                'products.id as product_id',
                DB::raw('COUNT(ratings.id) as total_ratings'),
                DB::raw('AVG(ratings.rating) as avg_rating')
            )
            ->groupBy('products.product_name', 'products.id')
            ->having('avg_rating', '>=', 4)
            ->orderByDesc('total_ratings')
            ->orderByDesc('avg_rating')
            ->limit(6)
            ->get();

        // Match dengan products di database
        $recommendations = [];
        foreach ($popularDestinations as $popular) {
            $product = Product::where('id', $popular->product_id)
                ->where('seat_status', 'Available')
                ->first();
            
            if ($product) {
                $product->total_ratings = $popular->total_ratings;
                $product->avg_rating = $popular->avg_rating;
                $recommendations[] = $product;
            }
        }

        return view('welcome', compact('recommendations'));
    }

    /**
     * Setelah login - Tanya preferensi untuk CBF
     */
    public function showPreferenceForm()
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('message', 'Silakan login terlebih dahulu untuk mendapatkan rekomendasi personal');
        }

        return view('customer.recommendations.preferences');
    }

    /**
     * Generate rekomendasi CBF berdasarkan preferensi
     */
    public function generateCBFRecommendations(Request $request)
    {
        $request->validate([
            'activities' => 'required|array|min:1',
            'activities.*' => 'string',
            'preferred_time' => 'nullable|string',
            'difficulty' => 'nullable|string',
            'package_type' => 'nullable|integer',
            'budget_range' => 'required|string'
        ]);

        // Simpan preferensi user
        if (Auth::check()){
            Auth::user()->preferences()->updateOrCreate(
                ['user_id' => Auth::id()],
                [
                    'preferred_activities' => json_encode($request->activities),
                    'preferred_time' => $request->preferred_time,
                    'difficulty_level' => $request->difficulty,
                    'package_type' => $request->package_type,
                    'budget_range' => $request->budget_range
                ]
            );
        }

        // MAPPING: Aktivitas → Destinasi
        $destinationMapping = [
            'hiking' => ['bromo', 'dieng', 'ijen'],
            'beach' => ['bali', 'pacitan'],
            'nature' => ['tumpak sewu', 'batu', 'pacitan'],
            'cultural' => ['jogja', 'borobudur', 'bali'],
            'adventure' => ['bromo', 'ijen', 'dieng'],
            'photography' => ['bromo', 'tumpak sewu', 'bali', 'dieng']
        ];

        // MAPPING: Waktu → Destinasi
        $timeMapping = [
            'sunrise' => ['bromo', 'ijen', 'dieng'],
            'anytime' => [] // All destinations
        ];

        // MAPPING: Difficulty → Karakteristik
        $difficultyKeywords = [
            'easy' => ['pantai', 'beach', 'bali', 'batu', 'borobudur'],
            'moderate' => ['pacitan', 'tumpak sewu', 'dieng', 'jogja'],
            'challenging' => ['bromo', 'ijen']
        ];

        // Kumpulkan destinasi yang match dengan aktivitas
        $recommendedDestinations = [];
        foreach ($request->activities as $activity) {
            if (isset($destinationMapping[$activity])) {
                $recommendedDestinations = array_merge(
                    $recommendedDestinations, 
                    $destinationMapping[$activity]
                );
            }
        }

        // Filter berdasarkan waktu favorit
        if ($request->preferred_time && $request->preferred_time !== 'anytime') {
            if (isset($timeMapping[$request->preferred_time])) {
                $timeDestinations = $timeMapping[$request->preferred_time];
                $recommendedDestinations = array_intersect($recommendedDestinations, $timeDestinations);
            }
        }

        // Tambahkan destinasi berdasarkan difficulty
        if ($request->difficulty && isset($difficultyKeywords[$request->difficulty])) {
            $recommendedDestinations = array_merge(
                $recommendedDestinations,
                $difficultyKeywords[$request->difficulty]
            );
        }

        // Hapus duplikat
        $recommendedDestinations = array_unique($recommendedDestinations);

        // CONTENT-BASED FILTERING
        $query = Product::query();

        // 1. Filter berdasarkan destinasi hasil mapping
        if (!empty($recommendedDestinations)) {
            $query->where(function($q) use ($recommendedDestinations) {
                foreach ($recommendedDestinations as $destination) {
                    $q->orWhereRaw('LOWER(product_name) LIKE ?', ["%{$destination}%"])
                      ->orWhereRaw('LOWER(slug) LIKE ?', ["%{$destination}%"])
                      ->orWhereRaw('LOWER(description) LIKE ?', ["%{$destination}%"]);
                }
            });
        }

        // 2. Filter tipe paket
        if ($request->package_type) {
            $query->where('category_id', $request->package_type);
        }

        // 3. Filter budget
        switch ($request->budget_range) {
            case 'budget':
                $query->where('price', '<', 500000);
                break;
            case 'medium':
                $query->whereBetween('price', [500000, 1000000]);
                break;
            case 'premium':
                $query->where('price', '>', 1000000);
                break;
        }

        // 4. ✅ PERBAIKAN: Exclude produk yang sudah di-rating user (JOIN dengan products)
        if (Auth::check()) {
            $userRatedProductIds = Rating::join('products', 'ratings.product_id', '=', 'products.id')
                ->where('ratings.user_name', Auth::user()->name)
                ->pluck('products.id');
            
            $query->whereNotIn('id', $userRatedProductIds);
        }

        // 5. Ambil produk yang available
        $baseRecommendations = $query->where('seat_status', 'Available')->get();

        // 6. Hitung CBF Score
        $scoredRecommendations = $baseRecommendations->map(function($product) use ($request, $recommendedDestinations) {
            $score = 0;
            $productSlug = strtolower($product->slug);
            $productName = strtolower($product->product_name);
            $productDesc = strtolower($product->description ?? '');
            
            // Score 1: Activity match (40 points)
            $activityMatches = 0;
            foreach ($recommendedDestinations as $destination) {
                if (str_contains($productSlug, $destination) || 
                    str_contains($productName, $destination) ||
                    str_contains($productDesc, $destination)) {
                    $activityMatches++;
                    break;
                }
            }
            $score += $activityMatches > 0 ? 40 : 0;
            
            // Score 2: Time preference match (20 points)
            if ($request->preferred_time === 'sunrise') {
                $sunriseKeywords = ['sunrise', 'bromo', 'ijen', 'dieng'];
                foreach ($sunriseKeywords as $keyword) {
                    if (str_contains($productName, $keyword) || str_contains($productDesc, $keyword)) {
                        $score += 20;
                        break;
                    }
                }
            } else {
                $score += 10; // Bonus untuk anytime
            }
            
            // Score 3: Popularity (25 points)
            $popularityCount = Rating::where('product_id', $product->id)->count();
            $score += min(25, $popularityCount * 1.5);
            
            // Score 4: Average rating (15 points)
            $avgRating = Rating::where('product_id', $product->id)->avg('rating');
            if ($avgRating) {
                $score += ($avgRating / 5) * 15;
            }
            
            $product->cbf_score = round($score, 2);
            return $product;
        });

        // 7. Sort by score
        $recommendations = $scoredRecommendations
            ->sortByDesc('cbf_score')
            ->take(6)
            ->values();

        return view('customer.recommendations.index', compact('recommendations'));
    }

    /**
     * Hybrid: CBF + Collaborative Filtering
     */
    public function generateHybridRecommendations()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // ✅ PERBAIKAN: Cek rating berdasarkan user_name
        $userRatings = Rating::where('user_name', $user->name)->get();
        
        if ($userRatings->isEmpty()) {
            return redirect()->route('customer.recommendations.preferences')
                ->with('message', 'Berikan rating terlebih dahulu untuk mendapatkan rekomendasi pintar!');
        }

        // 1. CONTENT-BASED FILTERING (60%)
        $cbfScores = $this->calculateCBFScore($userRatings);

        // 2. COLLABORATIVE FILTERING (40%)
        $cfScores = $this->calculateCFScore($userRatings);

        // 3. Gabungkan scores
        $hybridRecommendations = $this->combineScores($cbfScores, $cfScores);

        return view('customer.recommendations.index', [
            'recommendations' => $hybridRecommendations,
            'type' => 'hybrid'
        ]);
    }

    /**
     * Calculate CBF Score berdasarkan riwayat rating user
     */
    private function calculateCBFScore($userRatings)
    {
        // ✅ PERBAIKAN: Ambil product_id dari ratings yang tinggi
        $likedProductIds = $userRatings->where('rating', '>=', 4)
            ->pluck('product_id');
        
        if ($likedProductIds->isEmpty()) {
            return [];
        }

        // Ambil produk yang pernah disukai
        $likedProducts = Product::whereIn('id', $likedProductIds)->get();

        if ($likedProducts->isEmpty()) {
            return [];
        }

        // Analisis pola
        $avgPrice = $likedProducts->avg('price');
        $categoryPreference = $likedProducts->pluck('category_id')->mode();

        // ✅ PERBAIKAN: Exclude berdasarkan product_id
        $ratedProductIds = $userRatings->pluck('product_id');

        $similarProducts = Product::where('seat_status', 'Available')
            ->whereNotIn('id', $ratedProductIds)
            ->get();

        // Calculate similarity score
        $scores = [];
        foreach ($similarProducts as $product) {
            $score = 0;
            
            // Similarity 1: Category match (40 points)
            if ($categoryPreference && $product->category_id == $categoryPreference[0]) {
                $score += 40;
            }
            
            // Similarity 2: Price similarity (30 points)
            $priceDiff = abs($product->price - $avgPrice) / max($avgPrice, 1);
            $score += max(0, 30 * (1 - $priceDiff));
            
            // Similarity 3: Popularity (30 points)
            $popularityCount = Rating::where('product_id', $product->id)->count();
            $score += min(30, $popularityCount * 2);
            
            $scores[$product->id] = round($score, 2);
        }

        return $scores;
    }

    /**
     * Calculate CF Score menggunakan Cosine Similarity
     */
    private function calculateCFScore($userRatings)
    {
        $currentUser = Auth::user()->name;
        
        // ✅ PERBAIKAN: Buat user-item matrix dengan product_id
        $allRatings = Rating::select('user_name', 'product_id', 'rating')->get();
        $userItemMatrix = $allRatings->groupBy('user_name');

        // Hitung cosine similarity
        $similarities = [];
        $currentUserVector = $userRatings->mapWithKeys(function($rating) {
            return [$rating->product_id => $rating->rating];
        })->toArray();
        
        foreach ($userItemMatrix as $otherUser => $ratings) {
            if ($otherUser === $currentUser) continue;
            
            $otherUserVector = $ratings->mapWithKeys(function($rating) {
                return [$rating->product_id => $rating->rating];
            })->toArray();
            
            $similarity = $this->cosineSimilarity($currentUserVector, $otherUserVector);
            
            if ($similarity > 0) {
                $similarities[$otherUser] = $similarity;
            }
        }

        // Sort by similarity
        arsort($similarities);
        $topSimilarUsers = array_slice($similarities, 0, 10, true);

        if (empty($topSimilarUsers)) {
            return [];
        }

        // ✅ PERBAIKAN: Ambil rekomendasi berdasarkan product_id
        $scores = [];
        $userRatedProductIds = $userRatings->pluck('product_id');

        foreach ($topSimilarUsers as $similarUser => $similarity) {
            $similarUserRatings = Rating::where('user_name', $similarUser)
                ->where('rating', '>=', 4)
                ->get();
            
            foreach ($similarUserRatings as $rating) {
                // Skip jika sudah di-rating
                if ($userRatedProductIds->contains($rating->product_id)) {
                    continue;
                }
                
                $product = Product::where('id', $rating->product_id)
                    ->where('seat_status', 'Available')
                    ->first();
                
                if ($product) {
                    if (!isset($scores[$product->id])) {
                        $scores[$product->id] = 0;
                    }
                    $scores[$product->id] += $similarity * $rating->rating;
                }
            }
        }

        return $scores;
    }

    /**
     * Cosine Similarity calculation
     */
    private function cosineSimilarity($vectorA, $vectorB)
    {
        $commonItems = array_intersect_key($vectorA, $vectorB);
        
        if (empty($commonItems)) {
            return 0;
        }

        $dotProduct = 0;
        $magnitudeA = 0;
        $magnitudeB = 0;

        foreach ($commonItems as $item => $value) {
            $dotProduct += $vectorA[$item] * $vectorB[$item];
            $magnitudeA += pow($vectorA[$item], 2);
            $magnitudeB += pow($vectorB[$item], 2);
        }

        $magnitudeA = sqrt($magnitudeA);
        $magnitudeB = sqrt($magnitudeB);

        if ($magnitudeA == 0 || $magnitudeB == 0) {
            return 0;
        }

        return $dotProduct / ($magnitudeA * $magnitudeB);
    }

    /**
     * Combine CBF and CF scores
     */
    private function combineScores($cbfScores, $cfScores)
    {
        $allProductIds = array_unique(array_merge(
            array_keys($cbfScores), 
            array_keys($cfScores)
        ));
        
        $hybridScores = [];

        foreach ($allProductIds as $productId) {
            $cbf = $cbfScores[$productId] ?? 0;
            $cf = $cfScores[$productId] ?? 0;
            
            $cbfMax = !empty($cbfScores) ? max($cbfScores) : 1;
            $cfMax = !empty($cfScores) ? max($cfScores) : 1;
            
            $cbfNorm = ($cbf / max($cbfMax, 1)) * 100;
            $cfNorm = ($cf / max($cfMax, 1)) * 100;
            
            $hybridScores[$productId] = (0.6 * $cbfNorm) + (0.4 * $cfNorm);
        }

        arsort($hybridScores);
        $topProductIds = array_slice(array_keys($hybridScores), 0, 6);
        
        return Product::whereIn('id', $topProductIds)
            ->where('seat_status', 'Available')
            ->get()
            ->sortByDesc(function($product) use ($hybridScores) {
                return $hybridScores[$product->id] ?? 0;
            })
            ->values();
    }
}