<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //query utk nambah data dummy
        DB::table('tb_product')->insert([
            [
                'product_name'=>'Smart Phone',
                'price'=>150000,
                'product_description'=>'This is a description for dummy data',
                'category_id'=>'2',
                'created_at'=>now()
            ],
            [
                'product_name'=>'Smart Watch',
                'price'=>550000,
                'product_description'=>'This is a description for dummy data',
                'category_id'=>'2',
                'created_at'=>now()
            ],
            [
                'product_name'=>'Laptop',
                'price'=>4500000,
                'product_description'=>'This is a description for dummy data',
                'category_id'=>'2',
                'created_at'=>now()
            ]   
        ]
    );
    }
}