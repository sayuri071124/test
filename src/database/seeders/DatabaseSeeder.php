<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::table('products')->insert([
           'id' => 1,
           'product_name' => 'キウイ',
           'price' => 800
        ]);
        DB::table('products')->insert([
            'id' => 2,
            'product_name' => 'ストロベリー',
            'price' => 1,200
        ]);
        DB::table('products')->insert([
            'id' => 3,
            'product_name' => 'オレンジ',
            'price' => 850
        ]);
        DB::table('products')->insert([
            'id' => 4,
            'product_name' => 'スイカ',
            'price' => 700
        ]);
        DB::table('products')->insert([
            'id' => 5,
            'product_name' => 'ピーチ',
            'price' => 1,000
        ]);
        DB::table('products')->insert([
            'id' => 6,
            'product_name' => 'シャインマスカット',
            'price' => 1,400
        ]);
        DB::table('products')->insert([
            'id' => 7,
            'product_name' => 'パイナップル',
            'price' => 800
        ]);
        DB::table('products')->insert([
            'id' => 8,
            'product_name' => 'ブドウ',
            'price' => 1,100
        ]);
        DB::table('products')->insert([
            'id' => 9,
            'product_name' => 'バナナ',
            'price' => 600
        ]);
        DB::table('products')->insert([
            'id' => 10,
            'product_name' => 'メロン',
            'price' => 900
        ]);
    }
        // \App\Models\User::factory(10)->create();
}