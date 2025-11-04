<!-- resources/views/books/create.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a New Book</title>
    <!-- You can add a CSS framework like Tailwind or Bootstrap here -->
</head>
<form action="{{ route('books.store') }}" method="POST">
    @csrf

    <!-- Title Field -->
    <div>
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}">
    </div>

    <!-- Author Field -->
    <div>
        <label for="author">Author</label>
        <input type="text" id="author" name="author" value="{{ old('author') }}">
    </div>

    <!-- Genre Dropdown -->
    <div>
        <label for="genre_id">Genre</label>
        <select name="genre_id" id="genre_id">
            <option value="">Select a Genre</option>
            @foreach($genres as $genre)
                <option value="{{ $genre->id }}" {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit">Submit</button>
</form>