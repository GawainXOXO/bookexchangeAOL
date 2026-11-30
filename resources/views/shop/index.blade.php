@extends('layouts.app')
@section('title', 'Koleksi Buku')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Koleksi Buku</h1>
            <p class="text-secondary mb-0">
                @if (request('q'))
                    {{ $books->total() }} hasil untuk "<strong>{{ request('q') }}</strong>"
                @else
                    Temukan buku favoritmu dan pesan langsung.
                @endif
            </p>
        </div>
        <div class="category-pills d-flex flex-wrap gap-2">
            <a href="{{ route('shop.index', ['q' => request('q')]) }}"
               class="btn btn-sm {{ request('category') ? 'btn-outline-secondary' : 'btn-brand' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->id, 'q' => request('q')]) }}"
                   class="btn btn-sm {{ request('category') == $category->id ? 'btn-brand' : 'btn-outline-secondary' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </div>

    @if ($books->isEmpty())
        <div class="text-center text-secondary py-5">
            <i class="fa-regular fa-face-frown fa-2x mb-2"></i>
            <p>Belum ada buku yang cocok.</p>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-3">
            @foreach ($books as $book)
                <div class="col">
                    <a href="{{ route('shop.show', $book) }}" class="card book-card h-100 text-decoration-none text-reset shadow-sm">
                        <img src="{{ $book->image_url }}" class="book-cover" alt="Cover {{ $book->title }}" loading="lazy">
                        <div class="card-body p-3 d-flex flex-column">
                            <span class="badge text-bg-light align-self-start mb-2">{{ $book->category->name }}</span>
                            <h2 class="book-title fw-semibold mb-1">{{ $book->title }}</h2>
                            <div class="small text-secondary mb-2">{{ $book->author }}</div>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="fw-bold">{{ $book->formatted_price }}</span>
                                @if ($book->stock < 1)
                                    <span class="badge text-bg-secondary">Habis</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection
