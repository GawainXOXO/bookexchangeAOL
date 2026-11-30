<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Models\Format;
use App\Services\BookImageService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(private BookImageService $images)
    {
    }

    public function index(Request $request)
    {
        $books = Book::with(['category', 'format'])
            ->search($request->query('q'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.form', [
            'book' => new Book(),
            'categories' => Category::orderBy('name')->get(),
            'formats' => Format::orderBy('name')->get(),
        ]);
    }

    public function store(BookRequest $request)
    {
        $data = $request->validated();
        $data['image'] = $this->images->store($request->file('image'));

        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('admin.books.form', [
            'book' => $book,
            'categories' => Category::orderBy('name')->get(),
            'formats' => Format::orderBy('name')->get(),
        ]);
    }

    public function update(BookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->images->delete($book->image);
            $data['image'] = $this->images->store($request->file('image'));
        } else {
            unset($data['image']);
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $this->images->delete($book->image);
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
