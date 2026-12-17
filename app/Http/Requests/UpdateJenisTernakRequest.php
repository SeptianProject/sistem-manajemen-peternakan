<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJenisTernakRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('jenis_ternak', 'nama')->ignore($this->route('jenisTernak')),
            ],
            'suhu_min' => [
                'nullable',
                'numeric',
                'between:-99.99,99.99',
                Rule::when($this->filled('suhu_max'), ['lte:suhu_max']),
            ],
            'suhu_max' => ['nullable', 'numeric', 'between:-99.99,99.99'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'suhu_min.lte' => 'Suhu minimum tidak boleh lebih besar dari suhu maksimum.',
        ];
    }
}
