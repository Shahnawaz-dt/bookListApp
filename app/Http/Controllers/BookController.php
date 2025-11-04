<?php

namespace App\Http\Controllers;
use App\Http\Controllers\BookController;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    //
/**
     * Show the form for creating a new book.
     */

    public function index()
    {
        // Get all books from the database
        $books = Book::all();

        // Pass the books to the view
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            
        ]);

        // Create a new book in the database
        Book::create($validated);

        // Redirect to a success page (e.g., the list of books)
        return redirect()->route('books.index')->with('success', 'Book created successfully!');
    }
    public function show(Book $book)
    {
        // Laravel automatically finds the book by its ID using "Route Model Binding".
        // No need for Book::find($id);
        
        return view('books.show', compact('book'));
    }
}


