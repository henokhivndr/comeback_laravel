@extends('layouts.main')

@section('content')
    <h1 class='text-5xl font-bold ml-100 mt-15'>Halaman Detail Produk</h1>
    <div class="flow-root mt-10">
        <div class="ml-45 flex items-start gap-4">
            <img alt="" src="https://images.unsplash.com/photo-1633332755192-727a05c4013d?auto=format&amp;fit=crop&amp;q=80&amp;w=1160" class="size-20 rounded object-cover">

        <div>
        <h3 class="font-medium text-gray-900 sm:text-lg">Detail Produk</h3>

        <a href='/product' class="mt-2 text-gray-700 hover:text-blue-500 hover:underline">
            Kembali ke Halaman Product
        </a>
    </div>
    </div>
        <dl class="mt-5 -my-3 divide-y divide-gray-200 rounded border border-gray-200 text-sm">
            <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-gray-900">Nama Produk</dt>

                <dd class="text-gray-700 sm:col-span-2">{{$product_detail['product_name']}}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-gray-900">Harga</dt>

                <dd class="text-gray-700 sm:col-span-2">{{$product_detail['price']}}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                <dt class="font-medium text-gray-900">Deskripsi</dt>

                <dd class="text-gray-700 sm:col-span-2">{{$product_detail['product_description']}}</dd>
            </div>
        </dl>
    </div>
@endsection