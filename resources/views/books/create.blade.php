
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a New Book</title>
    <!-- You can add a CSS framework like Tailwind or Bootstrap here -->
</head>
<body>
    <h1>Create a New Book</h1>

    <form action="{{ route('books.store') }}" method="POST">
        <h1>Title</h1>
        <input type="text" id="title" name="title"> <br>
        <h1>Author</h1>
        <input type="text" id="author" name="author">
        @csrf  <!-- This is a required security token -->
        <br>

        <button type="submit">Create Book</button>
    </form>

</body>
</html>