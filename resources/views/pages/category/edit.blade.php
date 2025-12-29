@extends('layouts.main')

@section('content')
    <div class="p-6 max-w-xl mx-auto">
        <h1 class="text-2xl font-semibold text-indigo-700 mb-6">
            Edit Category
        </h1>

        <div class="bg-white shadow-lg rounded-xl p-6 border border-indigo-100">
            <form action="/category/{{$data['id_category']}}" method="POST">
                @method('PUT')
                @csrf

                {{-- Category Name --}}
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-indigo-700 mb-2">
                        Category Name
                    </label>
                    <input
                        type="text"
                        name="category_name"
                        placeholder="e.g. Electronics"
                        autocomplete='off'
                        value="{{$data['category_name']}}"
                        class="w-full px-4 py-2.5 rounded-lg border border-indigo-200
                               bg-indigo-50/30
                               text-gray-800 text-sm
                               placeholder:text-indigo-300
                               focus:outline-none
                               focus:ring-2 focus:ring-indigo-400
                               focus:border-indigo-500
                               transition duration-200"
                    >
                    @error('category_name')
                        <p class='text-red-600'>{{$message}}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-indigo-700 mb-2">
                        Description
                    </label>
                    <textarea
                        name="description"
                        rows="4"
                        placeholder="Write a short description..."
                        class="w-full px-4 py-2.5 rounded-lg border border-indigo-200
                               bg-indigo-50/30
                               text-gray-800 text-sm
                               placeholder:text-indigo-300
                               focus:outline-none
                               focus:ring-2 focus:ring-indigo-400
                               focus:border-indigo-500
                               transition duration-200 resize-none"
                    >{{$data['description']}}</textarea>
                    @error('description')
                        <p class='text-red-600'>{{$message}}</p>
                    @enderror
                </div>

                {{-- Action --}}
                <div class="flex justify-end gap-3">
                    <a
                        href="/category"
                        class="px-4 py-2.5 rounded-lg text-sm font-medium
                           bg-indigo-100 text-indigo-700
                           hover:bg-indigo-200 transition">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-lg text-sm font-semibold
                               bg-indigo-600 text-white
                               hover:bg-indigo-700
                               shadow-md hover:shadow-lg
                               transition">
                        Edit Category
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection