<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;


class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronicsCategory = Category::where('name', 'Electronics')->first();
        if($electronicsCategory){
            Product::create([
                'category_id' => $electronicsCategory->id,
                'brand_id'=> 1,
                'admin_id' => 1, 
                'admin_type' => 'admin',
                'product_name' => 'nokia asa',
                'product_code' => 'NKDP',
                'product_color' => 'Blue',
                'family_color' => 'blue',
                'group_code' => 'NKD',
                'product_price' => 37000,
                'product_discount' => 1000,
                'product_discount_amount' => 1000,
                'discount_applied_on' => 'product',
                'product_gst' => 12,
                'final_price' => 35600,
                'main_image' => '',
                'product_weight' => 1,
                'product_video' => '',
                'description' => 'Test Product',
                'wash_care' => '',
                'search_keywords' => '',
                'stock' => 10,
                'sort' => 1,
                'meta_title' => 'Nokia',
                'meta_description' => 'noka ph',
                'meta_keywords' => '',
                'is_featured' => 'No',
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
