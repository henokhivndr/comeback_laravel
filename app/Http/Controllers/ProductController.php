<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//pake modelnya di controller
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request) {
        $toko = [
            'nama_tempat'=>'Henokh Store',
            'alamat'=>'Jl.Bintara Raya No.48',
            'tipe'=>'Toko Elektronik'
        ];

        $search = $request->keyword;

        $product = Product::when($search, function($query, $search) {
            return $query->where('product_name','like', "%{$search}%");            
        })->get(); //query utk mengambil semua data di tabel

        return view('pages.product.show', [
            'data_toko'=>$toko,
            'data_product'=>$product
        ]);
    }

    public function add() {
        return view ('pages.product.add');
    }

    public function store(Request $request) {

        //validasi semua data yang diinput wajib diisi
        $request->validate([
                'nama_produk'=>'required|min: 8',
                'harga'=>'required',
                'deskripsi'=>'required'
            ], [
                'nama_produk.min'=>'Nama Produk minimal 8 Karakter',
                'nama_produk.required'=>'Nama Produk Wajib Diisi',
                'harga.required'=>'Harga Produk Wajib Diisi',
                'deskripsi.required'=>'Deskripsi Produk Wajib Diisi'
            ]);
        
        //query utk menambahkan data ke tb_product dengan cara Eloquent ORM
        Product::create([
            'product_name'=>$request->nama_produk,
            'price'=>$request->harga,
            'product_description'=>$request->deskripsi,
            'category_id'=>2
        ]);

        //redirect ke halaman product (opsional)
        return redirect('/product')->with('pesan', 'Selamat, data yang anda input berhasil ditambahkan');
    }

    public function show($id) {
        //query untuk memanggil data sesuai id nya
        $data = Product::findOrFail($id);

        return view ('pages.product.detail', ['product_detail'=>$data]);
    }

    public function edit($id) {
        $data = Product::findOrFail($id);

        return view ('pages.product.edit', ['data'=>$data]);
    }

    public function update($id, Request $request) {
        $request->validate([
                'nama_produk'=>'required|min: 8',
                'harga'=>'required',
                'deskripsi'=>'required'
            ], [
                'nama_produk.min'=>'Nama Produk minimal 8 Karakter',
                'nama_produk.required'=>'Nama Produk Wajib Diisi',
                'harga.required'=>'Harga Produk Wajib Diisi',
                'deskripsi.required'=>'Deskripsi Produk Wajib Diisi'
            ]);

        //query utk update data
        Product::where('id_product', $id)->update([
            'product_name'=>$request->nama_produk,
            'price'=>$request->harga,
            'product_description'=>$request->deskripsi
        ]);

        return redirect ('/product')->with('success', 'selamat, data berhasil diedit');
    }

    public function destroy($id) {
        //query utk hapus data
        Product::findOrFail($id)->delete();

        return redirect('/product')->with('message', 'data berhasil dihapus');
    }
}