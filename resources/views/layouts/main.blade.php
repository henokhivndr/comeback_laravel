<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Home Page</title>
  </head>
  <body class="bg-gray-50">
    <!-- Navigation -->
    @include('layouts.navbar')

    <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden">
        @yield('content')      
    </div>

    {{-- Footer --}}
  </body>
</html>