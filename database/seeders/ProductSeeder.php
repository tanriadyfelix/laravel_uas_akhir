<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product; // 1. Pastikan model di-import

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 2. Gunakan tanda '$' pada variabel $i
        for($i=0; $i<10; $i++) {
            
            // 3. Simpan nama ke variabel agar bisa dipakai di URL image
            $name = fake('id_ID')->name(2); 

            Product::create([
                'name'        => $name,
                'description' => fake('id_ID')->paragraph(3),
                'price'       => fake()->numberBetween(10, 1000),
                'image' => 'https://picsum.photos/200/300?random=' . $i,
            ]);
        }
    }
}