<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([

            [
                'name'=>'Laptop Lenovo',
                'description'=>'Powerful Laptop',
                'price'=>650,
                'image'=>'laptop.jpg',
                'stock'=>20,
            ],

            [
                'name'=>'MacBook Air',
                'description'=>'Apple Laptop',
                'price'=>999,
                'image'=>'macbook.jpg',
                'stock'=>15,
            ],

            [
                'name'=>'Dell Inspiron',
                'description'=>'Dell Laptop',
                'price'=>700,
                'image'=>'dell.jpg',
                'stock'=>18,
            ],

            [
                'name'=>'Gaming Mouse',
                'description'=>'RGB Mouse',
                'price'=>35,
                'image'=>'mouse.jpg',
                'stock'=>50,
            ],

            [
                'name'=>'Keyboard',
                'description'=>'Mechanical Keyboard',
                'price'=>60,
                'image'=>'keyboard.jpg',
                'stock'=>40,
            ],

            [
                'name'=>'Monitor',
                'description'=>'27 inch Monitor',
                'price'=>220,
                'image'=>'monitor.jpg',
                'stock'=>25,
            ],

            [
                'name'=>'USB Hub',
                'description'=>'USB-C Hub',
                'price'=>25,
                'image'=>'hub.jpg',
                'stock'=>60,
            ],

            [
                'name'=>'Webcam',
                'description'=>'HD Webcam',
                'price'=>50,
                'image'=>'webcam.jpg',
                'stock'=>30,
            ],

            [
                'name'=>'Headphones',
                'description'=>'Wireless Headphones',
                'price'=>80,
                'image'=>'headphone.jpg',
                'stock'=>35,
            ],

            [
                'name'=>'Portable SSD',
                'description'=>'Fast SSD',
                'price'=>120,
                'image'=>'ssd.jpg',
                'stock'=>20,
            ]

        ]);
    }
}