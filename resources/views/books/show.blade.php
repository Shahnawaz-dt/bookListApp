<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a New Book</title>
    <!-- You can add a CSS framework like Tailwind or Bootstrap here -->
</head>

resources/views/books/show.blade.php 

<h1> {{ $book->title }} </h1>
<p><strong>Author:</strong> {{ $book->author }}</p>

<!-- Display the genre name -->
<p>
    <strong>Genre:</strong>
    @if($book->genre)
        {{ $book->genre->name }}
    @else
        No Genre
    @endif
</p>

<p><strong>Created at:</strong> {{ $book->created_at->format('F j, Y') }}</p>

<a href="{{ route('books.index') }}">← Back to all books</a>