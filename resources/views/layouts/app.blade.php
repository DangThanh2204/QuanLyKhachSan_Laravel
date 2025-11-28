<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hotel Manager')</title>

    <!-- Preload critical resources -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style">

    <!-- Bootstrap + Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS riêng -->
    @vite([
        'resources/css/header.css',
        'resources/css/navbar.css',
        'resources/css/footer.css',
        'resources/css/sections.css',
        'resources/js/app.js',
        'resources/js/search-box.js',
        'resources/js/navbar.js'
    ])
    @stack('styles')
</head>
<body>
    {{-- Header / Navbar --}}
    @include('partials.header')

    {{-- Nội dung trang --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    <!-- JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Initialize logo effects -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logo sẽ tự động có hiệu ứng sau khi trang load
            setTimeout(() => {
                if (window.logoEffects) {
                    window.logoEffects.celebrate();
                }
            }, 1000);
        });
    </script>
</body>
</html>