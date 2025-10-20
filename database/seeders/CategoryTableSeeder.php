<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Carbon\Carbon;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create parent categories first
        $electronics = Category::create([
            'parent_id' => null,
            'name' => 'Electronics',
            'url' => 'electronics',
            'image' => '',
            'size_chart' => '',
            'discount' => 0,
            'description' => '',
            'meta_title' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'status' => 1,
            'menu_status' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $appliances = Category::create([
            'parent_id' => null,
            'name' => 'Appliances',
            'url' => 'appliance',
            'image' => '',
            'size_chart' => '',
            'discount' => 0,
            'description' => '',
            'meta_title' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'status' => 1,
            'menu_status' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Add subcategory 'Mobile' under 'Electronics'
        Category::create([
            'parent_id' => $electronics->id,
            'name' => 'Mobile',
            'url' => 'mobile',
            'image' => '',
            'size_chart' => '',
            'discount' => 0,
            'description' => '',
            'meta_title' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'status' => 1,
            'menu_status' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
