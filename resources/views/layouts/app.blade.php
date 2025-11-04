<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Book Library')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    <header class="bg-blue-600 text-white shadow-md">
        <nav class="container mx-auto p-4 flex justify-between items-center">
            <a href="{{ route('books.index') }}" class="text-2xl font-bold">Book Library</a>
            <a href="{{ route('books.create') }}" class="bg-blue-500 hover:bg-blue-700 px-4 py-2 rounded font-semibold">
                Create a New Book
            </a>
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
</body>
</html>