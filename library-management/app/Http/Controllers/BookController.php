<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // GET /books — list with search, category filter, pagination
    public function index(Request $request)
    {
        $search   = $request->query('q');
        $category = $request->query('category');

        $books = Book::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'ILIKE', "%{$search}%")
                      ->orWhere('author', 'ILIKE', "%{$search}%");
                });
            })
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderBy('book_id')
            ->paginate(10)
            ->withQueryString();

        $categories = Book::CATEGORIES;

        return view('books.index', compact('books', 'categories'));
    }
    

    // GET /books/create — empty form
    public function create()
    {
        return view('books.create', [
            'book'       => new Book(),
            'categories' => Book::CATEGORIES,
        ]);
    }

    // POST /books — save new book
    public function store(Request $request)
    {
        $data = $this->validateBook($request);

        $book = Book::create($data);

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" created");
    }

    // GET /books/{book} — book details + borrowing history
    public function show(Book $book)
    {
        $borrowings = $book->borrowings()
            ->with('member')
            ->orderByDesc('borrow_date')
            ->get();

        return view('books.show', compact('book', 'borrowings'));
    }

    // GET /books/{book}/edit — form filled with current data
    public function edit(Book $book)
    {
        return view('books.edit', [
            'book'       => $book,
            'categories' => Book::CATEGORIES,
        ]);
    }

    // PUT /books/{book} — save changes
    public function update(Request $request, Book $book)
    {
        $data = $this->validateBook($request, $book);

        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" updated");
    }

    // DELETE /books/{book} — delete book (its borrowings are deleted by ON DELETE CASCADE)
    public function destroy(Book $book)
    {
        $title = $book->title;
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', "Book \"{$title}\" deleted");
    }

    // Shared validation for store() and update()
    private function validateBook(Request $request, ?Book $book = null): array
    {
        $data = $request->validate([
            'isbn' => [
                'required', 'max:20',
                // on edit, ignore this book's own ISBN
                Rule::unique('books', 'isbn')->ignore($book?->book_id, 'book_id'),
            ],
            'title'          => ['required', 'max:150'],
            'author'         => ['required', 'max:100'],
            'category'       => ['required', Rule::in(Book::CATEGORIES)],
            'published_year' => ['required', 'integer', 'between:1900,' . date('Y')],
            'copies'         => ['required', 'integer', 'min:0'],
            'shelf'          => ['nullable', 'max:20'],
        ], [
            'published_year.between' => 'Must be 1900 to ' . date('Y') . '.',
        ]);

        $data['status'] = $data['copies'] > 0 ? 'Available' : 'Unavailable';

        return $data;
    }
    
}