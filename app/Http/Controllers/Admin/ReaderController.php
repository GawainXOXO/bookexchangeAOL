<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reader;

class ReaderController extends Controller
{
    public function index()
    {
        $readers = Reader::with('books')->latest()->paginate(15);

        return view('admin.readers.index', compact('readers'));
    }
}
