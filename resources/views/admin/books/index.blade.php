@extends('layouts.app')
@section('title', 'Kelola Buku')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kelola Buku</h1>
        <a href="{{ route('admin.books.create') }}" class="btn btn-brand"><i class="fa-solid fa-plus me-1"></i>Tambah buku</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th class="d-none d-md-table-cell">Kategori</th>
                        <th class="d-none d-lg-table-cell">Format</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td><img src="{{ $book->image_url }}" class="thumb" alt=""></td>
                            <td>
                                <div class="fw-semibold">{{ $book->title }}</div>
                                <div class="small text-secondary">{{ $book->author }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $book->category->name }}</td>
                            <td class="d-none d-lg-table-cell">{{ $book->format->name }}</td>
                            <td class="text-end text-nowrap">{{ $book->formatted_price }}</td>
                            <td class="text-end">
                                <span class="badge {{ $book->stock > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $book->stock }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('shop.show', $book) }}" class="btn btn-sm btn-outline-secondary" title="Lihat"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada buku.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $books->links('pagination::bootstrap-5') }}
    </div>
@endsection
