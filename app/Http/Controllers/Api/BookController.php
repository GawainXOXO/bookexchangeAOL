<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Services\BookImageService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(private BookImageService $images)
    {
    }

    public function index(Request $request)
    {
        return Book::with(['category', 'format'])
            ->search($request->query('q'))
            ->orderBy('title')
            ->paginate(20);
    }

    public function show(Book $book)
    {
        return $book->load(['category', 'format']);
    }

    public function store(BookRequest $request)
    {
        $data = $request->validated();
        $data['image'] = $this->images->store($request->file('image'));

        return response()->json(Book::create($data), 201);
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

        return $book->fresh(['category', 'format']);
    }

    public function destroy(Book $book)
    {
        $this->images->delete($book->image);
        $book->delete();

        return response()->noContent();
    }
}
