<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //sintaks laravel utk membuat tabel produk
        Schema::create('tb_product', function (Blueprint $table) {
            $table->id('id_product');//defaultnya id
            $table->string('product_name', 150);//defaultnya length 255
            $table->integer('price');
            $table->text('product_description');
            $table->integer('category_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};