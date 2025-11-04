<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
    public function index(){
        return view('admin.product.create');
    }

    public function manage() {
        $currentAdmin = Auth::id();
        $products = Product::where('user_id', $currentAdmin)->get();
        return view('admin.product.manage', compact('products'));
    }

    public function review_manage(){
        return view('admin.product.manage_product_review');
    }

    public function storeproduct(Request $request){
        try {
            $request->validate([
                'product_name'=>'required|string|max:255',
                'description'=>'nullable|string',
                'sku'=>'required|string|unique:products,sku',
                'category_id'=>'required|exists:categories,id',
                'price'=>'required|numeric|min:0',
                'seat_quantity'=>'required|integer|min:0',
                'slug' => 'required|string|unique:products,slug',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpg,jpeg'
            ]);
            
            $primaryImage = null;
            $additionalImages = [];
            
            // Handle upload gambar
            if($request->hasFile('images')){ 
                $uploadPath = storage_path('app/public/product_images');
                
                // Buat folder kalau belum ada
                if(!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                foreach($request->file('images') as $index => $file){ 
                    try {
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        
                        // Move file
                        $file->move($uploadPath, $filename);
                        
                        $path = 'product_images/' . $filename;
                        
                        // Gambar pertama jadi primary
                        if($index === 0) {
                            $primaryImage = $path;
                        } else {
                            $additionalImages[] = $path;
                        }
                    } catch (\Exception $e) {
                        return redirect()->back()->with('error', 'Gagal upload gambar: ' . $e->getMessage())->withInput();
                    }
                }
            }
            
            $product = Product::create([
                'product_name' => $request->product_name,
                'description' => $request->description,
                'primary_image' => $primaryImage,
                'additional_images' => !empty($additionalImages) ? $additionalImages : null,
                'sku' => $request->sku,
                'category_id' => $request->category_id,
                'user_id' => Auth::id(),
                'price' => $request->price,
                'seat_quantity' => $request->seat_quantity,
                'slug' => $request->slug,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
            ]);

            return redirect()->back()->with('message', 'Produk berhasil ditambahkan!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan produk: ' . $e->getMessage())->withInput();
        }
    }


    public function showproduct($id){
        $product_info = Product::findOrFail($id); 
        $categories = Category::all();
        return view('admin.product.edit', compact('product_info', 'categories'));
    }

    public function updateproduct(Request $request, $id){
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'required|string|unique:products,sku,' . $id,
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'seat_quantity' => 'required|integer|min:0',
            'slug' => 'required|string|unique:products,slug,' . $id,
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        // Handle upload gambar baru
        if($request->hasFile('images')){ 
            // $uploadPath = storage_path('app/public/product_images');
            $uploadPath = public_path('product_images');
            
            if(!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            $newAdditionalImages = $product->additional_images ?? [];
            
            foreach($request->file('images') as $index => $file){ 
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($uploadPath, $filename);
                $path = 'product_images/' . $filename;
                
                // Jika belum ada primary image
                if(!$product->primary_image) {
                    $validated['primary_image'] = $path;
                } else {
                    $newAdditionalImages[] = $path;
                }
            }
            
            $validated['additional_images'] = $newAdditionalImages;
        }

        $product->update($validated);

        return redirect()->back()->with('message', 'Product berhasil diupdate');
    }

    public function deleteproduct($id){
        $product = Product::findOrFail($id);
        
        // Hapus primary image
        if($product->primary_image) {
            Storage::disk('public')->delete($product->primary_image);
        }
        
        // Hapus additional images
        if($product->additional_images) {
            foreach($product->additional_images as $imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
        }
        
        $product->delete();

        return redirect()->back()->with('message', 'Produk berhasil dihapus');
    }

    // Method baru untuk hapus gambar by index
    public function deleteImageByIndex(Request $request, $productId, $index){
        $product = Product::findOrFail($productId);
        $allImages = $product->getAllImages();
        
        if(!isset($allImages[$index])) {
            return response()->json(['success' => false, 'message' => 'Gambar tidak ditemukan'], 404);
        }
        
        $imageToDelete = $allImages[$index];
        
        // Hapus file dari storage
        Storage::disk('public')->delete($imageToDelete['path']);
        
        // Update database
        if($imageToDelete['is_primary']) {
            // Jika yang dihapus primary, set additional pertama jadi primary
            $additionalImages = $product->additional_images ?? [];
            
            if(count($additionalImages) > 0) {
                $product->primary_image = $additionalImages[0];
                array_shift($additionalImages); // Hapus yang sudah jadi primary
                $product->additional_images = $additionalImages;
            } else {
                $product->primary_image = null;
                $product->additional_images = null;
            }
        } else {
            // Hapus dari additional images
            $additionalImages = $product->additional_images ?? [];
            $realIndex = $index - 1; // Karena primary di index 0
            
            if(isset($additionalImages[$realIndex])) {
                array_splice($additionalImages, $realIndex, 1);
                $product->additional_images = $additionalImages;
            }
        }
        
        $product->save();
        
        return response()->json(['success' => true, 'message' => 'Gambar berhasil dihapus']);
    }

    public function showDetail($slug){
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('product-detail', compact('product'));
    }
    
}