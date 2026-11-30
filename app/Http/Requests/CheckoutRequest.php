<?php

namespace App\Http\Requests;

use App\Models\Reader;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'min:10', 'max:500'],
            'shipping' => ['required', Rule::in(Reader::SHIPPING_OPTIONS)],
            'payment_method' => ['required', Rule::in(Reader::PAYMENT_METHODS)],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$this->route('book')->stock],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.max' => 'Stok tidak cukup. Sisa stok: :max.',
        ];
    }
}
