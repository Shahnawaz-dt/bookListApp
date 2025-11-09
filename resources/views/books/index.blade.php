@extends('layouts.app')

@section('title', 'All Books')

@section('content')
    <div class="container py-5">
    <div class="row justify-content-center">
    <h1 class="text-3xl font-bold mb-6">All Books</h1>

    @if(isset($books) && $books->count() > 0)
   
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($books as $book)
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-xl font-semibold mb-2">
                        <a href="{{ route('books.show', $book->id) }}" class="text-blue-600 hover:underline">
                            {{ $book->title }}
                        </a>
                    </h2>
                    <p class="text-gray-600">by {{ $book->author }}</p>
                    @if($book->genre)
                        <p class="text-sm text-gray-500 mt-2">Genre: {{ $book->genre->name }}</p>
                    @endif
                </div>
            @endforeach
        </div>
        </div>
        </div>
    @else
        <p class="text-gray-500">No books found. Why not <a href="{{ route('books.create') }}" class="text-blue-600 hover:underline">create one</a>?</p>
    @endif
@endsection