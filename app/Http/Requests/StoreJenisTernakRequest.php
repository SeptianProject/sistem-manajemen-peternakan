<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJenisTernakRequest extends FormRequest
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
            'nama' => ['required', 'string', 'max:50', Rule::unique('jenis_ternak', 'nama')],
            'suhu_min' => ['nullable', 'numeric', 'between:-99.99,99.99'],
            'suhu_max' => ['nullable', 'numeric', 'between:-99.99,99.99'],
        ];
    }
}
