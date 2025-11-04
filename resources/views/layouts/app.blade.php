{{-- resources/views/books/show.blade.php --}}

@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-4xl font-bold mb-4">{{ $book->title }}</h1>
        <p class="text-xl text-gray-600 mb-2"><strong>Author:</strong> {{ $book->author }}</p>
        <p class="text-lg text-gray-500 mb-4">
            <strong>Genre:</strong>
            @if($book->genre)
                {{ $book->genre->name }}
            @else
                Not specified
            @endif
        </p>
        <p class="text-sm text-gray-400">Added on: {{ $book->created_at->format('F j, Y') }}</p>

        <hr class="my-6">

        <!-- Action Buttons -->
        <div class="space-x-4">
            <a href="{{ route('books.edit', $book->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                Edit Book
            </a>

            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded"
                        onclick="return confirm('Are you sure you want to delete this book?')">
                    Delete Book
                </button>
            </form>
        </div>

        <hr class="my-6">

        <a href="{{ route('books.index') }}" class="text-blue-600 hover:underline">&larr; Back to all books</a>
    </div>
@endsection