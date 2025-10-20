<?php

namespace Database\Seeders;
use App\Models\ProductsAttribute;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProuctsAttributesTableseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstProduct = \App\Models\Product::first();
        if ($firstProduct) {
            $productAttributesRecords = [
                [
                    'product_id' => $firstProduct->id,
                    'sku' => 's24',
                    'size' => 15,
                    'price' => 35500,
                    'stock'  => 10,
                    'sort' => 1,
                    'status' => 1
                ],
                [
                    'product_id' => $firstProduct->id,
                    'sku' => 's24-s',
                    'size' => 15.6,
                    'price' => 36500,
                    'stock'  => 8,
                    'sort' => 2,
                    'status' => 1
                ],
                [
                    'product_id' => $firstProduct->id,
                    'sku' => 's24-pro',
                    'size' => 15.6,
                    'price' => 37500,
                    'stock'  => 5,
                    'sort' => 3,
                    'status' => 1
                ]
            ];
            ProductsAttribute::insert($productAttributesRecords);
        }
       
    }
}
