@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
    <h1 class="h3 mb-4">Checkout</h1>

    <div class="row g-4">
        <div class="col-lg-8 order-2 order-lg-1">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('shop.purchase', $book) }}" method="POST" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <x-field name="name" label="Nama lengkap" />
                            </div>
                            <div class="col-md-6">
                                <x-field name="email" label="Email" type="email" />
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Alamat pengiriman</label>
                                <textarea id="address" name="address" rows="3"
                                          class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <x-select name="shipping" label="Pengiriman" :options="array_combine($shippingOptions, $shippingOptions)" />
                            </div>
                            <div class="col-md-4">
                                <x-select name="payment_method" label="Metode pembayaran" :options="array_combine($paymentMethods, $paymentMethods)" />
                            </div>
                            <div class="col-md-4">
                                <x-field name="quantity" label="Jumlah" type="number" :value="old('quantity', 1)" min="1" :max="$book->stock" />
                            </div>
                        </div>
                        <button type="submit" class="btn btn-brand mt-4">
                            <i class="fa-solid fa-lock me-2"></i>Buat pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4 order-1 order-lg-2">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex gap-3">
                    <img src="{{ $book->image_url }}" class="thumb" alt="">
                    <div>
                        <div class="fw-semibold">{{ $book->title }}</div>
                        <div class="small text-secondary">{{ $book->author }}</div>
                        <div class="fw-bold mt-1">{{ $book->formatted_price }}</div>
                        <div class="small text-secondary">Sisa stok: {{ $book->stock }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
