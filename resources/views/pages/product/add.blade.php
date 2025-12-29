@extends ('layouts.main')

@section('content')

    <div class="container mx-auto px-5 py-10">
        <h1 class="text-2xl font-bold mb-8">Tambah Produk Baru</h1>

        <div class="bg-white shadow-md rounded-lg p-6 max-w-2xl">
            <form action="/product" method="post">
                @csrf
                <div class="mb-6">
                    <label for="nama_produk" class="block text-gray-700 font-semibold mb-2">
                        Nama Produk
                    </label>
                    <input 
                        type="text" 
                        id="nama_produk" 
                        name="nama_produk" 
                        autocomplete="off"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan nama produk"
                        value="{{old('nama_produk')}}"
                    >
                    @error('nama_produk')
                        <p class='text-red-600'>{{$message}}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="harga" class="block text-gray-700 font-semibold mb-2">
                        Harga
                    </label>
                    <input 
                        type="number" 
                        id="harga" 
                        name="harga" 
                        autocomplete="off"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan harga produk"
                        min="0"
                        value="{{old('harga')}}"
                    >
                    @error('harga')
                        <p class='text-red-600'>{{$message}}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="deskripsi" class="block text-gray-700 font-semibold mb-2">
                        Deskripsi
                    </label>
                    <textarea 
                        id="deskripsi" 
                        name="deskripsi" 
                        autocomplete="off"
                        rows="5"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan deskripsi produk"
                        value="{{old('deskripsi')}}"
                    ></textarea>
                    @error('deskripsi')
                        <p class='text-red-600'>{{$message}}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button 
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-200"
                    >
                        Tambah Produk
                    </button>
                </div>

            </form>
        </div>
    </div>

@endsection