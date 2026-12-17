<?php

namespace App\Modules\Commerce\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pemilik' && $this->user()?->client_id !== null;
    }

    public function rules(): array
    {
        return [
            'jenis_produksi_id' => ['required', 'integer', 'exists:jenis_produksi,id'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'unit_price' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'stock_quantity' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'unit' => ['required', 'string', 'max:20'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
