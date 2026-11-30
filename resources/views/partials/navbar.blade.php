@php($isAdmin = request()->routeIs('admin.*'))
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand brand" href="{{ $isAdmin ? route('admin.books.index') : route('shop.index') }}">
            <i class="fa-solid fa-book-open me-1"></i> bookexchange
            @if ($isAdmin)<span class="badge text-bg-dark ms-1 align-middle">admin</span>@endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <form class="d-flex my-2 my-lg-0 ms-lg-4 flex-grow-1 search-form" role="search"
                  action="{{ $isAdmin ? route('admin.books.index') : route('shop.index') }}">
                <input class="form-control" type="search" name="q" value="{{ request('q') }}"
                       placeholder="Cari judul atau penulis…" aria-label="Cari">
            </form>
            <ul class="navbar-nav ms-auto">
                @if ($isAdmin)
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('admin.books.*')) active @endif" href="{{ route('admin.books.index') }}">Buku</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('admin.categories.*')) active @endif" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('admin.readers.*')) active @endif" href="{{ route('admin.readers.index') }}">Pembeli</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('shop.index') }}"><i class="fa-solid fa-store me-1"></i>Lihat toko</a></li>
                @else
                    <li class="nav-item"><a class="nav-link active" href="{{ route('shop.index') }}">Koleksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.books.index') }}"><i class="fa-solid fa-gear me-1"></i>Admin</a></li>
                @endif
            </ul>
        </div>
    </div>
</nav>
