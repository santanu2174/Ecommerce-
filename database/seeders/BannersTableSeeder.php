<?php

namespace Database\Seeders;
use App\Models\Banner;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bannerRecords = [
            ['id'=>1, 'type'=>'Slider', 'image'=>'banner1.jpg', 'link'=>'', 'title'=>'Products On Sale', 'alt'=>'Products on Sale', 'sort'=>1, 'status' =>1],
            ['id'=>2, 'type'=>'Slider', 'image'=>'banner2.jpg', 'link'=>'', 'title'=>'New Arrivals', 'alt'=>'New Arrivals', 'sort'=>2, 'status' =>1],
            ['id'=>3, 'type'=>'Slider', 'image'=>'electronics1.jpg', 'link'=>'', 'title'=>'Products On Sale', 'alt'=>'Products on Sale', 'sort'=>3, 'status' =>1],
        ];
        foreach($bannerRecords as $record){
            Banner::create($record);
        };
    }
}
