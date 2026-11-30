@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
    <h1 class="h3 mb-3">Kategori</h1>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6">Tambah kategori</h2>
                    <form action="{{ route('admin.categories.store') }}" method="POST" novalidate>
                        @csrf
                        <x-field name="name" label="Nama kategori" />
                        <button class="btn btn-brand mt-3 w-100"><i class="fa-solid fa-plus me-1"></i>Tambah</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Nama</th><th class="text-end">Jumlah buku</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td class="text-end">{{ $category->books_count }}</td>
                                <td class="text-end">
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" @disabled($category->books_count > 0)
                                                title="{{ $category->books_count > 0 ? 'Masih dipakai buku' : 'Hapus' }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
