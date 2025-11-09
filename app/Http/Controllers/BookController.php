<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $books = Book::with('genre')->latest()->get();
        return view('books.index', compact('books'));
    }

    public function home()
    {
        $books = Book::with('genre')->latest()->get();
        return view('layouts.home', compact('books'));
    }

    //    public function inventory()
    // {
    //     $books = Book::with('genre')->latest()->get();
    //     return view('books.inventory', compact('books'));
    // }

    // /**
public function inventory()
{
    // Example: show a list of books with quantity info
    $books = Book::all();
    return view('books.inventory', compact('books'));
}

    //   Show the form for creating a new resource.
    //  */
    public function create()
    {
        $genres = Genre::all();
        return view('books.create', compact('genres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'genre_id' => 'required|exists:genres,id',
        ]);

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Book created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $genres = Genre::all();
        return view('books.edit', compact('book', 'genres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $book->update($validated);

        return redirect()->route('books.show', $book->id)->with('success', 'Book updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}