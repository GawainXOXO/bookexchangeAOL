@extends('layouts.app')
@section('title', $book->title)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Koleksi</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.index', ['category' => $book->category_id]) }}">{{ $book->category->name }}</a></li>
            <li class="breadcrumb-item active text-truncate" aria-current="page">{{ $book->title }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <img src="{{ $book->image_url }}" class="img-fluid rounded book-cover-lg w-100" alt="Cover {{ $book->title }}">
                </div>
                <div class="col-md-8">
                    <span class="badge text-bg-light mb-2">{{ $book->category->name }} · {{ $book->format->name }}</span>
                    <h1 class="h3">{{ $book->title }}</h1>
                    <p class="text-secondary">oleh {{ $book->author }}</p>
                    <div class="fs-3 fw-bold mb-3">{{ $book->formatted_price }}</div>

                    <div class="d-flex align-items-center gap-3 mb-4">
                        @if ($book->stock > 0)
                            <a href="{{ route('shop.checkout', $book) }}" class="btn btn-brand btn-lg">
                                <i class="fa-solid fa-cart-shopping me-2"></i>Beli sekarang
                            </a>
                            <span class="text-secondary">Stok: {{ $book->stock }}</span>
                        @else
                            <button class="btn btn-secondary btn-lg" disabled>Stok habis</button>
                        @endif
                    </div>

                    <h2 class="h6 text-uppercase text-secondary">Detail buku</h2>
                    <table class="table table-sm spec-table mb-0">
                        <tr><th>Penerbit</th><td>{{ $book->publisher }}</td></tr>
                        <tr><th>Tanggal terbit</th><td>{{ $book->publication_date->translatedFormat('d F Y') }}</td></tr>
                        <tr><th>ISBN</th><td>{{ $book->isbn }}</td></tr>
                        <tr><th>Jumlah halaman</th><td>{{ $book->pages }}</td></tr>
                        <tr><th>Berat</th><td>{{ $book->weight_grams }} g</td></tr>
                        <tr><th>Dimensi</th><td>{{ $book->width_cm }} × {{ $book->length_cm }} cm</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
