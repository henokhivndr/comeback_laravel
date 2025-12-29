@extends('layouts.main')

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold text-gray-800">
            Category List
        </h1>

        <a href="/category/create"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            + Add Category
        </a>
    </div>

    @if(session('message'))
            <div class="flex items-start gap-3 p-4 mb-4 rounded-lg border border-indigo-200 bg-indigo-50 text-indigo-700">
                <svg class="w-5 h-5 mt-0.5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 13l4 4L19 7"/>
                </svg>
                <div class="text-sm">
                    <p class="font-semibold">Success</p>
                    <p class="opacity-80">{{session('message')}}</p>
                </div>
            </div>
    @endif
    
    @if(session('pesan'))
            <div class="flex items-start gap-3 p-4 mb-4 rounded-lg border border-indigo-200 bg-indigo-50 text-indigo-700">
                <svg class="w-5 h-5 mt-0.5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 13l4 4L19 7"/>
                </svg>
                <div class="text-sm">
                    <p class="font-semibold">Success</p>
                    <p class="opacity-80">{{session('pesan')}}</p>
                </div>
            </div>
    @endif

    @if(session('pesanan'))
            <div class="flex items-start gap-3 p-4 mb-4 rounded-lg border border-indigo-200 bg-indigo-50 text-indigo-700">
                <svg class="w-5 h-5 mt-0.5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 13l4 4L19 7"/>
                </svg>
                <div class="text-sm">
                    <p class="font-semibold">Success</p>
                    <p class="opacity-80">{{session('pesanan')}}</p>
                </div>
            </div>
    @endif

    {{-- Table --}}
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Category Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Description</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase">Action</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($data_kategori as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">{{$loop->iteration}}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{$item['category_name']}}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{$item['description']}}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="/category/{{$item['id_category']}}/edit"
                            class="text-yellow-500 hover:underline text-sm">
                            Edit
                        </a>
                        <button
                            onclick="openDeleteModal()"
                            type="button"
                            class="cursor-pointer text-red-600 hover:underline text-sm">
                            Delete
                        </button>
                        <a href='/category/{{$item['id_category']}}'
                            class="text-green-500 hover:underline text-sm">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

    {{-- Delete Modal --}}
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg w-96 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">
                Delete Category
            </h2>
            <p class="text-sm text-gray-600 mb-4">
                Are you sure you want to delete this category?
            </p>

            <div class="flex justify-end gap-2">
                <button
                    onclick="closeDeleteModal()"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">
                    Cancel
                </button>

                <form action="/category/{{$item['id_category']}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded text-sm">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Script --}}
    <script>
        function openDeleteModal() {
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
@endsection
