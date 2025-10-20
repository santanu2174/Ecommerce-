<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;


class BrandTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            ['name'=>'Arroe', 'url'=>'aroow'],
            ['name'=> 'HP', 'url'=>'hp'],
            ['name'=> 'sumsang', 'url'=>'sumsang'],
            ['name'=> 'Dell', 'url'=>'dell'],
            ['name'=> 'Nokia', 'url'=>'nokia-phone'],
        ];
        foreach($brands as $data){
            Brand::create([
                'name' => $data['name'],
                'image' => '',
              'logo' => '',
              'discount' => 0,
              'description' => '',
              'url' => $data['url'],
              'meta_title' => '',
              'meta_description' => '',
              'meta_keywords' => '',
              'status' => 1,
              'created_at' => Carbon::now(),
              'updated_at' => Carbon::now(),

            ]);
        };
        
    }
}
