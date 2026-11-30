<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Book;
use App\Models\Category;
use App\Models\Reader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->search($request->query('q'))
            ->when($request->query('category'), fn ($q, $id) => $q->where('category_id', $id))
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('shop.index', compact('books', 'categories'));
    }

    public function show(Book $book)
    {
        $book->load(['category', 'format']);

        return view('shop.show', compact('book'));
    }

    public function checkout(Book $book)
    {
        if ($book->stock < 1) {
            return redirect()->route('shop.show', $book)->with('error', 'Maaf, stok buku ini sudah habis.');
        }

        return view('shop.checkout', [
            'book' => $book,
            'shippingOptions' => Reader::SHIPPING_OPTIONS,
            'paymentMethods' => Reader::PAYMENT_METHODS,
        ]);
    }

    public function purchase(CheckoutRequest $request, Book $book)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $book) {
            // Kunci baris buku agar stok tidak minus kalau ada dua pembelian bersamaan.
            $book = Book::lockForUpdate()->findOrFail($book->id);
            abort_if($book->stock < $data['quantity'], 422, 'Stok tidak cukup.');

            $reader = Reader::create(collect($data)->except('quantity')->all());
            $reader->books()->attach($book->id, ['quantity' => $data['quantity']]);
            $book->decrement('stock', $data['quantity']);
        });

        return redirect()->route('shop.show', $book)
            ->with('success', 'Terima kasih! Pesanan kamu sudah kami terima.');
    }
}
