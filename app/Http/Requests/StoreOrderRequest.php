<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Items wajib diisi.',
            'items.min' => 'Order harus memiliki minimal 1 item.',
            'items.*.product_id.exists' => 'Produk dengan ID :input tidak ditemukan.',
            'items.*.product_id.distinct' => 'Produk tidak boleh duplikat dalam satu order.',
            'items.*.quantity.min' => 'Jumlah quantity minimal 1.',
        ];
    }
}