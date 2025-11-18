<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BagiBagiResep - Website Resep Interaktif')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Global CSS -->
    <!-- Note: CSS files are located in public/css/ directory -->

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Page-specific CSS -->
    @yield('styles')    
</head>
<body>
    @include('layouts.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('layouts.footer')
    
    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    
    <!-- Recipes Data (loaded first as it's used by other scripts) -->
    <!-- Note: JS files are located in public/js/ directory -->

    <script src="{{ asset('js/recipes.js') }}"></script>
    
    <!-- Global JS -->
    <script src="{{ asset('js/main.js') }}"></script>
    
    <!-- Page-specific JS -->
    @yield('scripts')
</body>
</html>

