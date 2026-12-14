<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKandangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->client_id !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('kandang', 'nama')
                    ->where('client_id', $this->user()->client_id)
                    ->ignore($this->route('kandang')->id),
            ],
            'lokasi' => ['sometimes', 'required', 'string', 'max:255'],
            'kapasitas' => ['sometimes', 'required', 'integer', 'between:1,65535'],
            'status' => ['sometimes', 'required', 'in:aktif,nonaktif'],
        ];
    }
}
