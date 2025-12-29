<?php

use Illuminate\Support\Facades\Route;

//WAJIB import controllernya dulu disini sebelum dipake
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/about', function() {
    $data = [
        'nama' => 'Henokh Ivander Sitorus',
        'umur'=> 17,
        'sekolah' => 'SMKN 26 Jakarta'
    ];

    return view ('pages.about', $data);
});

Route::view('/contact', 'pages.contact');

//satu controller bisa punya banyak method
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/add', [ProductController::class, 'add']); // untuk menampilkan halaman form data
Route::post('/product', [ProductController::class, 'store']); //utk mengelola data yang telah dikirim lewat form data
Route::get('/product/{id}', [ProductController::class, 'show']); //untuk menampilkan detail produk berdasarkan id

Route::get('/product/{id}/edit', [ProductController::class, 'edit']); //untuk menampilkan form edit
Route::put('/product/{id}', [ProductController::class, 'update']);//untuk mengelola yang telah diedit lewat form data
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

Route::resource('/category', CategoryController::class); //membuat routing menggunakan resource