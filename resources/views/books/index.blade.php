resources/views/posts/create.blade.php

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a New Book</title>
    <!-- You can add a CSS framework like Tailwind or Bootstrap here -->
</head>
<!-- <body>
    <h1>Create a New Post</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf  <!-- This is a required security token -->
        <a href="{{ route('books.create') }}" class="...">Create a New Post</a>

        <!-- <button type="submit">Create Book</button>
    </form> --> -->

<h1>Books List</h1>

<a href="{{ route('books.create') }}">Create a New Book</a>

<hr>

@if(isset($books) && count($books) > 0)
    <ul>
        @foreach($books as $book)
            <!-- Instead of just the title, make it a link -->
            <li>
                <a href="{{ route('books.show', $book->id) }}">
                    {{ $book->title }}
                </a>
                by {{ $book->author }}
            </li>
        @endforeach
    </ul>
@else
    <p>No books found.</p>
@endif

</body>
</html>