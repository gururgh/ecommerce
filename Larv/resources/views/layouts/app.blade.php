<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Piezas</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen font-sans">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <img src="/logos.png" alt="Logo" class="h-12 w-12 object-contain">
                <h1 class="text-3xl font-bold text-gray-800">Buscador de Piezas</h1>
            </div>
            <nav class="hidden md:flex space-x-6">
                <!-- <a href="{{ route('buscador') }}" class="text-blue-600 font-medium">Inicio</a> -->
            </nav>
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-600">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="border-t border-gray-700  pt-6 text-center text-gray-400">
            <p>Buscador de Piezas &copy; 2025</p>
        </div>

    </footer>

    @vite('resources/js/app.js')
</body>
</html>
