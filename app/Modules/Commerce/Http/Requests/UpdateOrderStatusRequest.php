<?php

namespace App\Modules\Commerce\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pemilik' && $this->user()?->client_id !== null;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:processing,shipped,completed'],
        ];
    }
}
