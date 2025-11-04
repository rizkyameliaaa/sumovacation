<?php

use App\Http\Controllers\Admin\AdminMainController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductAttributeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Customer\CustomerMainController;
use App\Http\Controllers\MasterCategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OpentripController;
use App\Http\Controllers\RecommendationController;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;


Route::get('/', function () {
    // Ambil rekomendasi populer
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

    $recommendations = [];
    foreach ($popularDestinations as $popular) {
        $product = Product::where(function($query) use ($popular) {
            $searchTerm = strtolower($popular->wisata);
            $query->whereRaw('LOWER(product_name) LIKE ?', ["%{$searchTerm}%"])
                  ->orWhereRaw('LOWER(slug) LIKE ?', ["%{$searchTerm}%"]);
        })
        ->where('seat_status', 'Available')
        ->first();
        
        if ($product) {
            $product->total_ratings = $popular->total_ratings;
            $product->avg_rating = $popular->avg_rating;
            $recommendations[] = $product;
        }
    }

    // Return welcome.blade.php dengan data rekomendasi
    return view('welcome', compact('recommendations'));
})->name('home');

Route::get('/dashboard', function () {
    return view('welcome');
})->middleware(['auth', 'verified', 'rolemanager:customer'])->name('dashboard');

//admin routes
Route::middleware(['auth', 'verified', 'rolemanager:admin'])->group(function (){
    Route::prefix('admin')->group(function (){
        Route::controller(AdminMainController::class)->group(function (){
            Route::get('/dashboard', 'index')->name('admin');
            Route::get('/settings', 'setting')->name('admin.settings');
            Route::get('/user/manage', 'manage_user')->name('admin.user.manage');
            Route::get('/cart/history', 'cart_history')->name('admin.cart.history');
            Route::get('/order/history', 'order_history')->name('admin.order.history');
            Route::get('/schedule/manage', 'schedule')->name('admin.schedule.manage');
        });
        Route::controller(CategoryController::class)->group(function (){
            Route::get('/category/create', 'index')->name('category.create');
            Route::get('/category/manage', 'manage')->name('category.manage');
        });
        Route::controller(ProductController::class)->group(function (){
            Route::get('/product/manage', 'manage')->name('product.manage');
            Route::get('/product/review/manage', 'review_manage')->name('product.review.manage');
            Route::get('/product/create', 'index')->name('product.create');
            Route::post('/product/store', 'storeproduct')->name('product.store');
            Route::get('/product/{id}', 'showproduct')->name('show.product');
            Route::put('/product/update/{id}', 'updateproduct')->name('update.product');
            Route::delete('/product/delete/{id}', 'deleteproduct')->name('delete.product');
            Route::delete('/product/image/delete-by-index/{productId}/{index}', 'deleteImageByIndex')->name('delete.product.image.by.index');
        });
        Route::controller(ProductAttributeController::class)->group(function (){
            Route::get('/product_attribute/create', 'index')->name('product_attribute.create');
            Route::get('/product_attribute/manage', 'manage')->name('product_attribute.manage');
        });
        Route::controller(MasterCategoryController::class)->group(function (){
            Route::post('/store/category', 'storecat')->name('store.cat');
            Route::get('/category/{id}', 'showcat')->name('show.cat');
            Route::put('/category/update/{id}', 'updatecat')->name('update.cat');
            Route::delete('/category/delete/{id}', 'deletecat')->name('delete.cat');
        });
    });
});

//customer routes
Route::middleware(['auth', 'verified', 'rolemanager:customer'])->group(function (){
    Route::prefix('user')->group(function (){
        Route::controller(CustomerMainController::class)->group(function (){
            Route::get('customer/profile', 'profile')->name('profile');
            Route::get('customer/privatetrip', 'privatetrip')->name('privatetrip');
        });
    });
    
    // 👇 ROUTES REKOMENDASI (Customer only)
    Route::prefix('customer/recommendations')->name('customer.recommendations.')->group(function () {
        Route::get('/preferences', [RecommendationController::class, 'showPreferenceForm'])
            ->name('preferences');
        
        Route::post('/generate', [RecommendationController::class, 'generateCBFRecommendations'])
            ->name('generate');
        
        Route::get('/hybrid', [RecommendationController::class, 'generateHybridRecommendations'])
            ->name('hybrid');
    });
});

Route::get('/opentrip', [OpentripController::class, 'index'])->name('opentrip');

// Product Detail Route (Public - bisa diakses tanpa login)
Route::get('/product/{slug}', [ProductController::class, 'showDetail'])->name('product.detail');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';