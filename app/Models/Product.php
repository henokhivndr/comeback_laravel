<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //inisialisasi tabel produk
    protected $table = 'tb_product';

    //inisialisasi primary key
    protected $primaryKey = 'id_product';

    //inisialisasi data yang dapat dimasukkan ke dalam tabel
    // protected $fillable = ['product_name', 'price', 'stock'];

    //inisialisasi data yang tidak dapat dimasukkan ke tabel
    protected $guarded = ['id_product'];
}