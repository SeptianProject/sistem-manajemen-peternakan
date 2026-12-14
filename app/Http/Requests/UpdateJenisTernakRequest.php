<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJenisTernakRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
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
                'max:50',
                Rule::unique('jenis_ternak', 'nama')->ignore($this->route('jenisTernak')->id),
            ],
            'suhu_min' => ['sometimes', 'nullable', 'numeric', 'between:-99.99,99.99'],
            'suhu_max' => ['sometimes', 'nullable', 'numeric', 'between:-99.99,99.99'],
        ];
    }
}
