@extends('layouts.main')

@section('content')
<div class="p-6 max-w-2xl mx-auto">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-indigo-700">
            Category Detail
        </h1>

        <a href="/category"
           class="px-4 py-2 rounded-lg bg-indigo-100 text-indigo-700
                  hover:bg-indigo-200 transition text-sm font-medium">
            Back
        </a>
    </div>

    {{-- Card --}}
    <div class="bg-white shadow-lg rounded-xl border border-indigo-100 p-6">
        <div class="space-y-5">
            {{-- Category Name --}}
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-400 mb-1">
                    Category Name
                </p>
                <p class="text-lg font-semibold text-gray-800">
                    {{$data['category_name']}}
                </p>
            </div>

            {{-- Description --}}
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-400 mb-1">
                    Description
                </p>
                <p class="text-gray-700 leading-relaxed">
                    {{$data['description']}}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
