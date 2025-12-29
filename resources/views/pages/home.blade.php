@extends('layouts.main')

@section('content')
  <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-24 sm:py-32">
        <div class="text-center">
          <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-6xl">
            Welcome to Our
            <span class="text-indigo-600">Amazing Platform</span>
          </h1>
          <p class="mt-6 text-lg leading-8 text-gray-600 max-w-2xl mx-auto">
            Discover the power of modern design and seamless functionality. Build something extraordinary with our cutting-edge tools.
          </p>
          <div class="mt-10 flex items-center justify-center gap-x-6">
            <a href="#" class="rounded-md bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
              Get started
            </a>
            <a href="#" class="text-sm font-semibold leading-6 text-gray-900 hover:text-indigo-600 transition">
              Learn more <span aria-hidden="true">→</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Features Section -->
    <div class="py-24 sm:py-32 bg-gray-50">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
          <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Everything you need</h2>
          <p class="mt-6 text-lg leading-8 text-gray-600">
            Powerful features to help you succeed in your projects
          </p>
        </div>
        <div class="mx-auto mt-16 max-w-7xl">
          <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Feature 1 -->
            <div class="relative p-8 bg-white rounded-2xl shadow-sm hover:shadow-md transition border border-gray-200">
              <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-600 text-white mb-6">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 mb-2">Lightning Fast</h3>
              <p class="text-gray-600">Experience blazing fast performance with optimized code and efficient architecture.</p>
            </div>

            <!-- Feature 2 -->
            <div class="relative p-8 bg-white rounded-2xl shadow-sm hover:shadow-md transition border border-gray-200">
              <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-600 text-white mb-6">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 mb-2">Secure & Reliable</h3>
              <p class="text-gray-600">Your data is protected with enterprise-grade security and reliability you can trust.</p>
            </div>

            <!-- Feature 3 -->
            <div class="relative p-8 bg-white rounded-2xl shadow-sm hover:shadow-md transition border border-gray-200">
              <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-600 text-white mb-6">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 mb-2">Beautiful Design</h3>
              <p class="text-gray-600">Stunning interfaces that delight users and elevate your brand experience.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats Section -->
    <div class="bg-indigo-600 py-24 sm:py-32">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl lg:max-w-none">
          <div class="text-center">
            <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Trusted by thousands worldwide</h2>
            <p class="mt-4 text-lg leading-8 text-indigo-100">Join our growing community of satisfied users</p>
          </div>
          <dl class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="flex flex-col items-center justify-center p-8 bg-white/10 rounded-2xl backdrop-blur">
              <dt class="text-5xl font-bold text-white">10K+</dt>
              <dd class="mt-2 text-lg text-indigo-100">Active Users</dd>
            </div>
            <div class="flex flex-col items-center justify-center p-8 bg-white/10 rounded-2xl backdrop-blur">
              <dt class="text-5xl font-bold text-white">99.9%</dt>
              <dd class="mt-2 text-lg text-indigo-100">Uptime</dd>
            </div>
            <div class="flex flex-col items-center justify-center p-8 bg-white/10 rounded-2xl backdrop-blur">
              <dt class="text-5xl font-bold text-white">24/7</dt>
              <dd class="mt-2 text-lg text-indigo-100">Support</dd>
            </div>
            <div class="flex flex-col items-center justify-center p-8 bg-white/10 rounded-2xl backdrop-blur">
              <dt class="text-5xl font-bold text-white">5★</dt>
              <dd class="mt-2 text-lg text-indigo-100">Rating</dd>
            </div>
          </dl>
        </div>
      </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-white py-24 sm:py-32">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
          <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Ready to get started?</h2>
          <p class="mt-6 text-lg leading-8 text-gray-600">
            Join thousands of satisfied users and experience the difference today.
          </p>
          <div class="mt-10 flex items-center justify-center gap-x-6">
            <a href="#" class="rounded-md bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
              Start free trial
            </a>
            <a href="#" class="text-sm font-semibold leading-6 text-gray-900 hover:text-indigo-600 transition">
              Contact sales <span aria-hidden="true">→</span>
            </a>
          </div>
        </div>
      </div>
    </div>
@endsection