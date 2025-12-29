<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //query ambil semua data
        $data = Category::get();

        return view ('pages.category.show', ['data_kategori'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('pages.category.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //buat validasi 
        $request->validate([
            'category_name'=>'required',
            'description'=>'required'
        ], [
            'category_name.required'=>'Nama kategori wajib diisi',
            'description.required'=>'Deskripsi wajib diisi'
        ]);

        //query tambah data dengan eloquent orm
        Category::create([
            'category_name'=>$request->category_name,
            'description'=>$request->description
        ]);
        
        //redirect
        return redirect('/category')->with('message', 'data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $detail_category = Category::findOrFail($id);

        return view ('pages.category.detail', ['data'=>$detail_category]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data_edit = Category::findOrFail($id);

        return view('.pages.category.edit', ['data'=>$data_edit]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //validator
        $request->validate([
            'category_name'=>'required',
            'description'=>'required'
        ], [
            'category_name.required'=>'Nama kategori wajib diisi',
            'description.required'=>'Deskripsi wajib diisi'
        ]);

        //query edit
        Category::where('id_category', $id)->update([
            'category_name'=>$request->category_name,
            'description'=>$request->description
        ]);

        //redirect
        return redirect ('/category')->with('pesan', 'Data berhasil diedit!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //query hapus data berdasarkan id
        Category::findOrFail($id)->delete();

        //redirect
        return redirect ('/category')->with('pesanan', 'Data berhasil dihapus!');
    }
}