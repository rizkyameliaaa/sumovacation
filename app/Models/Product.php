<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Rating;
use App\Models\Category;      
use App\Models\User;

class Product extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'product_name',
        'description',
        'primary_image',           
        'additional_images',        
        'sku',
        'category_id',
        'user_id',
        'price',
        'seat_quantity',
        'seat_status',
        'slug',
        'visibility',
        'meta_title',
        'meta_description',
        'status'
    ];

    protected $casts = [
        'additional_images' => 'array',
    ];

    public function category(){ 
        return $this->belongsTo(Category::class);
    }

    public function user(){ 
        return $this->belongsTo(User::class);
    }

    public function getAllImages()
    {
        $images = [];
        
        if ($this->primary_image) {
            $images[] = [
                'path' => $this->primary_image,
                'is_primary' => true
            ];
        }
        
        if ($this->additional_images) {
            foreach ($this->additional_images as $img) {
                $images[] = [
                    'path' => $img,
                    'is_primary' => false
                ];
            }
        }
        
        return $images;
    }

    public function averageRating(){
        return round($this->ratings()->avg('rating'), 1);
    }

    public function totalRatings(){
        return $this->ratings()->count();
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
}