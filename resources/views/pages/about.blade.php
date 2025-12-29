@extends('layouts.main')

@section('content')
  <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden border-b border-gray-200">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="text-center">
          <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
            <span class="text-indigo-600">About Us</span>
          </h1>
          <p class="mt-4 text-lg text-gray-600">
            Kenali lebih dekat tentang kami
          </p>
        </div>
      </div>
    </div>

    <!-- Profile Card -->
    <div class="py-16 sm:py-24">
      <div class="mx-auto max-w-4xl px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
          <!-- Decorative Header -->
          <div class="h-32 bg-indigo-600"></div>
          
          <!-- Profile Content -->
          <div class="px-6 pb-8 -mt-16">
            <div class="flex justify-center">
              <div class="h-32 w-32 rounded-full bg-white p-2 shadow-lg">
                <div class="h-full w-full rounded-full bg-indigo-600 flex items-center justify-center">
                  <svg class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
              </div>
            </div>

            <div class="mt-6 text-center">
              <div class="bg-indigo-50 rounded-xl p-8 mt-6 border border-indigo-100">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Informasi Profil</h2>
                
                <div class="space-y-4 text-left max-w-2xl mx-auto">
                  <!-- Name -->
                  <div class="flex items-start p-4 bg-white rounded-lg shadow-sm hover:shadow-md transition border border-gray-200">
                    <div class="">
                      <div class="h-10 w-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                      </div>
                    </div>
                    <div class="ml-4 flex-1">
                      <p class="text-sm font-medium text-gray-500">Nama</p>
                      <p class="mt-1 text-lg font-semibold text-gray-900">{{$nama}}</p>
                    </div>
                  </div>

                  <!-- Age -->
                  <div class="flex items-start p-4 bg-white rounded-lg shadow-sm hover:shadow-md transition border border-gray-200">
                    <div class="">
                      <div class="h-10 w-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                      </div>
                    </div>
                    <div class="ml-4 flex-1">
                      <p class="text-sm font-medium text-gray-500">Umur</p>
                      <p class="mt-1 text-lg font-semibold text-gray-900">{{$umur}} tahun</p>
                    </div>
                  </div>

                  <!-- School -->
                  <div class="flex items-start p-4 bg-white rounded-lg shadow-sm hover:shadow-md transition border border-gray-200">
                    <div class="">
                      <div class="h-10 w-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                      </div>
                    </div>
                    <div class="ml-4 flex-1">
                      <p class="text-sm font-medium text-gray-500">Sekolah</p>
                      <p class="mt-1 text-lg font-semibold text-gray-900">{{$sekolah}}</p>
                    </div>
                  </div>
                </div>

                <div class="mt-8 p-4 bg-indigo-100 rounded-lg border border-indigo-200">
                  <p class="text-sm text-indigo-900">
                    <span class="font-semibold">Selamat datang!</span> Kami senang memiliki Anda di sini. Terus semangat dalam mengejar impian dan tujuan Anda! 🎓
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Additional Info Section -->
    <div class="bg-white py-16 sm:py-24 border-t border-gray-200">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
          <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Tentang Platform Kami</h2>
          <p class="mt-6 text-lg leading-8 text-gray-600">
            Platform ini dirancang untuk memberikan pengalaman terbaik dalam mengelola informasi dan data pribadi Anda dengan aman dan efisien.
          </p>
        </div>

        <div class="mx-auto mt-16 max-w-7xl">
          <div class="grid grid-cols-1 gap-8 sm:grid-cols-3">
            <div class="text-center p-6 bg-white rounded-lg border border-gray-200 shadow-sm">
              <div class="mx-auto h-12 w-12 rounded-lg bg-indigo-600 flex items-center justify-center mb-4">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900">Aman & Terpercaya</h3>
              <p class="mt-2 text-gray-600">Data Anda dijaga dengan teknologi keamanan terkini</p>
            </div>

            <div class="text-center p-6 bg-white rounded-lg border border-gray-200 shadow-sm">
              <div class="mx-auto h-12 w-12 rounded-lg bg-indigo-600 flex items-center justify-center mb-4">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900">Cepat & Responsif</h3>
              <p class="mt-2 text-gray-600">Akses informasi Anda kapan saja dengan cepat</p>
            </div>

            <div class="text-center p-6 bg-white rounded-lg border border-gray-200 shadow-sm">
              <div class="mx-auto h-12 w-12 rounded-lg bg-indigo-600 flex items-center justify-center mb-4">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900">Mudah Digunakan</h3>
              <p class="mt-2 text-gray-600">Interface yang intuitif dan user-friendly</p>
            </div>
          </div>
        </div>
      </div>
    </div>

@endsection