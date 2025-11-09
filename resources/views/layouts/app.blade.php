<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Optional: your custom CSS -->
<link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Book Library')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @section('title', 'Home Page')

    @section('content')
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    <header class="bg-blue-600 text-white shadow-md">
        <nav class="container mx-auto p-4 flex justify-between items-center">
            <a href="{{ route('books.index') }}" class="btn btn-primary">Book Library</a>
            <a href="{{ route('home') }}" class="btn btn-primary">Home </a>
            <a href="{{ route('books.create') }}" class="btn btn-primary">Create a book </a>
            <a href="{{ route('books.inventory') }}" class="btn btn-primary">inventory</a>
            
            
        </nav>
    </header>

    <main class="container mx-auto p-4">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Page Content -->
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white text-center p-4 mt-8">
        <p>&copy; {{ date('Y') }} My Book Library. All rights reserved.</p>
    </footer>
    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>