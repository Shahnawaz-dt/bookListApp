<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $book->title }}</title>
    <!-- You can add a simple CSS framework like Tailwind or Bootstrap here for styling -->
</head>
<body>
    <div class="container">
        <h1>{{ $book->title }}</h1>
        <p><strong>Author:</strong> {{ $book->author }}</p>
        <p><strong>Created at:</strong> {{ $book->created_at->format('F j, Y') }}</p>

        <hr>

        <a href="{{ route('books.index') }}">← Back to all books</a>
    </div>
</body>
</html>