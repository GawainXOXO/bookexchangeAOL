<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $book = $this->route('book');
        $isUpdate = $book !== null;

        return [
            'title' => ['required', 'string', 'max:255', Rule::unique('books', 'title')->ignore($book)],
            'author' => ['required', 'string', 'min:3', 'max:255'],
            'isbn' => ['required', 'digits:13', Rule::unique('books', 'isbn')->ignore($book)],
            'publisher' => ['required', 'string', 'min:2', 'max:255'],
            'publication_date' => ['required', 'date', 'before_or_equal:today'],
            'pages' => ['required', 'integer', 'min:1'],
            'weight_grams' => ['required', 'integer', 'min:1'],
            'width_cm' => ['required', 'numeric', 'min:1'],
            'length_cm' => ['required', 'numeric', 'min:1'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'format_id' => ['required', 'exists:formats,id'],
            // Saat edit, gambar boleh dikosongkan (pakai gambar lama).
            'image' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'isbn' => 'ISBN',
            'publication_date' => 'publication date',
            'weight_grams' => 'weight',
            'width_cm' => 'width',
            'length_cm' => 'length',
            'category_id' => 'category',
            'format_id' => 'format',
        ];
    }
}
