<?php

namespace Database\Seeders;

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
    　　DB::table('m_products')->insert([
           'id' => 1,
           'product_name' => 'キウイ',
           'category_id' => 1,
           'price' => 800
        ]);
        DB::table('m_products')->insert([
            'id' => 2,
            'product_name' => 'ストロベリー',
            'category_id' => 1,
            'price' => 1,200
        ]);
        DB::table('m_products')->insert([
             'id' => 3,
            'product_name' => 'オレンジ',
            'category_id' => 1,
            'price' => 850
        ]);
        DB::table('m_products')->insert([
             'id' => 4,
            'product_name' => 'スイカ',
            'category_id' => 1,
            'price' => 700
        ]);
        DB::table('m_products')->insert([
             'id' => 5,
            'product_name' => 'ピーチ',
            'category_id' => 1,
            'price' => 1,000
        ]);
        DB::table('m_products')->insert([
             'id' => 6,
            'product_name' => 'シャインマスカット',
            'category_id' => 1,
            'price' => 1,400
        ]);
        DB::table('m_products')->insert([
             'id' => 7,
            'product_name' => 'パイナップル',
            'category_id' => 1,
            'price' => 800
        ]);
        DB::table('m_products')->insert([
             'id' => 8,
            'product_name' => 'ブドウ',
            'category_id' => 1,
            'price' => 1,100
        ]);
        DB::table('m_products')->insert([
             'id' => 9,
            'product_name' => 'バナナ',
            'category_id' => 1,
            'price' => 600
        ]);
        DB::table('m_products')->insert([
             'id' => 10,
            'product_name' => 'メロン',
            'category_id' => 1,
            'price' => 900
        ]);
    {
        // \App\Models\User::factory(10)->create();
    }
}