@extends('layouts.main')

@section('content')
    <div class="container mx-auto px-4 py-8">
    <h1 class='text-2xl font-bold text-gray-900 mb-6'>Selamat datang di halaman detail</h1>

    <a href="/product/add" class='mt-8 rounded-md shadow-lg drop-shadow-black px-3 py-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold'>Add Product</a>

    @if(session('pesan'))
      <div role="alert" class='bg-blue-300 text-blue-600 rounded-md mt-10 h-15'>
        <h1 class='font-semibold text-lg pt-4 ml-5'>{{session('pesan')}}</h1>   
      </div>
    @endif

    @if(session('success'))
      <div role="alert" class='bg-blue-300 text-blue-600 rounded-md mt-10 h-15'>
        <h1 class='font-semibold text-lg pt-4 ml-5'>{{session('success')}}</h1>   
      </div>
    @endif

    @if(session('message'))
      <div role="alert" class='bg-blue-300 text-blue-600 rounded-md mt-10 h-15'>
        <h1 class='font-semibold text-lg pt-4 ml-5'>{{session('message')}}</h1>   
      </div>
    @endif

    <div class="w-200 h-10 mt-10 flex bg-green-400 rounded-md">
        <h1 class='pt-2 pl-12 text-white font-semibold'>Selamat datang di {{$data_toko['tipe']}} {{$data_toko['nama_tempat']}} yang berlokasi di {{$data_toko['alamat']}}</h1>
    </div>

    <div class="mt-5">
        <form action="/product" method='GET'>
          <input type="text" name='keyword' class='px-2 py-2 border-2 border-indigo-600 rounded-md' placeholder="cari produk...">
          <button type='submit' class='px-2 py-2 bg-indigo-600 hover:bg-indigo-700 text-black font-semibold rounded-md'>Cari</button>
        </form>
    </div>
    <!-- Table Container -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mt-5 border border-gray-200">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-indigo-600">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                No
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                Nama Produk
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                Harga
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                Deskripsi
              </th>
              <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">
                Action
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <!-- Row Example 1 -->
            @forelse($data_product as $item)
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{$loop->iteration}}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                  {{$item['product_name']}}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                  {{$item['price']}}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                  {{$item['product_description']}}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                  <div class="flex items-center justify-center space-x-2">
                    <a href="/product/{{$item['id_product']}}/edit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                      <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                      Edit
                    </a>
                    <button type="button" onclick="openDeleteModal({{$item['id_product']}}, '{{$item['product_name']}}')" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition">
                      <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                      Delete
                    </button>
                    <a href="/product/{{$item['id_product']}}" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-black bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                      Detail
                    </a>
                  </div>
                </td>
              </tr>
            @empty
                <tr colspan='5'>
                  <td>Data tidak ditemukan</td>
                </tr>
            @endforelse
          </tbody>
        </table>

        <!-- Modal Delete (Hidden by default) -->
        <div id="deleteModal" class="hidden fixed inset-0 z-50 place-content-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
          <div class="w-full max-w-md ml-100 rounded-lg bg-white p-6 shadow-lg">
            <h2 id="modalTitle" class="text-xl font-bold text-gray-900 sm:text-2xl">Konfirmasi Hapus</h2>

            <div class="mt-4">
              <p class="text-pretty text-gray-700">
                Apakah Anda yakin ingin menghapus produk "<span id="productName" class="font-semibold"></span>"? 
                Tindakan ini tidak dapat dibatalkan.
              </p>
            </div>

            <footer class="mt-6 flex justify-end gap-2">
              <button type="button" onclick="closeDeleteModal()" class="rounded bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200">
                Cancel
              </button>

              <form id="deleteForm" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700">
                  Delete
                </button>
              </form>
            </footer>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function openDeleteModal(productId, productName) {
      document.getElementById('deleteModal').classList.remove('hidden');
      document.getElementById('productName').textContent = productName;
      document.getElementById('deleteForm').action = '/product/' + productId;
    }

    function closeDeleteModal() {
      document.getElementById('deleteModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal')?.addEventListener('click', function(e) {
      if (e.target === this) {
        closeDeleteModal();
      }
    });
  </script>
@endsection