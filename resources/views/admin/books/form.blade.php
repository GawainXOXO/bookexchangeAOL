@extends('layouts.app')
@php($editing = $book->exists)
@section('title', $editing ? 'Edit Buku' : 'Tambah Buku')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="h3 mb-3">{{ $editing ? 'Edit Buku' : 'Tambah Buku' }}</h1>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ $editing ? route('admin.books.update', $book) : route('admin.books.store') }}"
                          method="POST" enctype="multipart/form-data" novalidate>
                        @csrf
                        @if ($editing) @method('PUT') @endif

                        <div class="row g-3">
                            <div class="col-md-8">
                                <x-field name="title" label="Judul" :value="old('title', $book->title)" />
                            </div>
                            <div class="col-md-4">
                                <x-field name="isbn" label="ISBN (13 digit)" :value="old('isbn', $book->isbn)" inputmode="numeric" maxlength="13" />
                            </div>
                            <div class="col-md-6">
                                <x-field name="author" label="Penulis" :value="old('author', $book->author)" />
                            </div>
                            <div class="col-md-6">
                                <x-field name="publisher" label="Penerbit" :value="old('publisher', $book->publisher)" />
                            </div>
                            <div class="col-md-4">
                                <x-field name="publication_date" label="Tanggal terbit" type="date"
                                         :value="old('publication_date', $book->publication_date?->format('Y-m-d'))" />
                            </div>
                            <div class="col-md-4">
                                <x-select name="category_id" label="Kategori" :options="$categories->pluck('name', 'id')" :selected="$book->category_id" />
                            </div>
                            <div class="col-md-4">
                                <x-select name="format_id" label="Format" :options="$formats->pluck('name', 'id')" :selected="$book->format_id" />
                            </div>

                            <div class="col-6 col-md-3">
                                <x-field name="pages" label="Halaman" type="number" min="1" :value="old('pages', $book->pages)" />
                            </div>
                            <div class="col-6 col-md-3">
                                <x-field name="weight_grams" label="Berat (gram)" type="number" min="1" :value="old('weight_grams', $book->weight_grams)" />
                            </div>
                            <div class="col-6 col-md-3">
                                <x-field name="width_cm" label="Lebar (cm)" type="number" step="0.1" min="1" :value="old('width_cm', $book->width_cm)" />
                            </div>
                            <div class="col-6 col-md-3">
                                <x-field name="length_cm" label="Panjang (cm)" type="number" step="0.1" min="1" :value="old('length_cm', $book->length_cm)" />
                            </div>

                            <div class="col-md-6">
                                <x-field name="price" label="Harga (Rp)" type="number" min="0" :value="old('price', $book->price)" />
                            </div>
                            <div class="col-md-6">
                                <x-field name="stock" label="Stok" type="number" min="0" :value="old('stock', $book->stock)" />
                            </div>

                            <div class="col-12">
                                <label for="image" class="form-label">Cover</label>
                                <div class="d-flex gap-3 align-items-start">
                                    @if ($editing)
                                        <img src="{{ $book->image_url }}" class="thumb" alt="Cover saat ini">
                                    @endif
                                    <div class="flex-grow-1">
                                        <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp"
                                               class="form-control @error('image') is-invalid @enderror">
                                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        <div class="form-text">JPG, PNG, atau WEBP, maks. 2 MB.@if ($editing) Kosongkan kalau tidak ingin mengganti cover.@endif</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-brand"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan</button>
                            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
