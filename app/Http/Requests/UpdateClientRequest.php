<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_peternakan' => ['sometimes', 'required', 'string', 'max:100'],
            'alamat' => ['sometimes', 'required', 'string', 'max:255'],
            'no_telp' => ['sometimes', 'required', 'string', 'max:20'],
            'status' => ['sometimes', 'required', 'in:menunggu,aktif,nonaktif'],
        ];
    }
}
