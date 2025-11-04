<!-- resources/views/posts/create.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a New Book</title>
    <!-- You can add a CSS framework like Tailwind or Bootstrap here -->
</head>
<body>
    <h1>Create a New Post</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf  <!-- This is a required security token -->

        <div>
            <label for="title">Book Title:</label>
            <input type="text" id="title" name="title" required>
        </div>

        <br>

        <div>
            <label for="body">Book Body:</label>
            <textarea id="body" name="body" rows="10" required></textarea>
        </div>

        <br>

        <button type="submit">Create Book</button>
    </form>

</body>
</html>