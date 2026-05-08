<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = $this->filteredBooks($request)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function search(Request $request)
    {
        $books = $this->filteredBooks($request)
            ->orderBy('title')
            ->limit(25)
            ->get();

        return response()->json([
            'html' => view('books.partials.table', ['books' => $books])->render(),
            'count' => $books->count(),
        ]);
    }

    public function create()
    {
        return view('books.create', [
            'book' => new Book(['quantity_total' => 1, 'quantity_available' => 1]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['quantity_available'] = $data['quantity_available'] ?? $data['quantity_total'];

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validatedData($request, $book);
        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        if ($book->transactions()->where('status', 'issued')->exists()) {
            return back()->with('error', 'This book has an active issue record and cannot be deleted.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }

    private function filteredBooks(Request $request)
    {
        return Book::with('category')
            ->search($request->string('q')->toString())
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->availability === 'available', function ($query) {
                $query->where('quantity_available', '>', 0);
            })
            ->when($request->availability === 'issued', function ($query) {
                $query->where('quantity_available', '<=', 0);
            });
    }

    private function validatedData(Request $request, ?Book $book = null): array
    {
        $bookId = $book?->id ?? 'NULL';

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:40', "unique:books,isbn,{$bookId}"],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity_total' => ['required', 'integer', 'min:1'],
            'quantity_available' => ['nullable', 'integer', 'min:0', 'lte:quantity_total'],
        ]);
    }
}
