@extends('layouts.app')
@section('title', 'Pembeli')

@section('content')
    <h1 class="h3 mb-3">Pembeli & Pesanan</h1>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Pembeli</th><th>Buku dipesan</th><th class="d-none d-md-table-cell">Pengiriman</th><th class="d-none d-md-table-cell">Pembayaran</th><th>Tanggal</th></tr>
                </thead>
                <tbody>
                    @forelse ($readers as $reader)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $reader->name }}</div>
                                <div class="small text-secondary">{{ $reader->email }}</div>
                            </td>
                            <td>
                                @foreach ($reader->books as $book)
                                    <div>{{ $book->title }} <span class="text-secondary">× {{ $book->pivot->quantity }}</span></div>
                                @endforeach
                            </td>
                            <td class="d-none d-md-table-cell">{{ $reader->shipping }}</td>
                            <td class="d-none d-md-table-cell">{{ $reader->payment_method }}</td>
                            <td class="text-nowrap small">{{ $reader->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $readers->links('pagination::bootstrap-5') }}
    </div>
@endsection
