<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Rating;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        $csvFile = database_path('seeders/ratings.csv');
        
        if (!file_exists($csvFile)) {
            echo "File CSV tidak ditemukan!\n";
            return;
        }

        $file = fopen($csvFile, 'r');
        
        // Skip header row
        fgetcsv($file);
        
        $imported = 0;
        $notFound = 0;
        
        while (($row = fgetcsv($file)) !== false) {
            // $row[0] = No, $row[1] = User, $row[2] = Ratin, $row[3] = Wisata
            
            $product = Product::whereRaw('LOWER(product_name) LIKE ?', 
                ['%' . strtolower(trim($row[3])) . '%']
            )->first();
            
            if ($product) {
                Rating::create([
                    'product_id' => $product->id,
                    'user_name' => $row[1],
                    'rating' => $row[2],
                    'rated_at' => now(),
                ]);
                $imported++;
            } else {
                echo "Product tidak ditemukan: {$row[3]}\n";
                $notFound++;
            }
        }
        
        fclose($file);
        
        echo "Import selesai! Berhasil: {$imported}, Tidak ditemukan: {$notFound}\n";
    }
}