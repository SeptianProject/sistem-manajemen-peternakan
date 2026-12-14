<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePetugasRequest extends FormRequest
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
            'user_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::unique('petugas', 'user_id')->ignore($this->route('petugas')->id),
                Rule::exists('users', 'id')
                    ->where('client_id', $this->user()->client_id)
                    ->where('role', 'petugas'),
            ],
            'jabatan_id' => ['sometimes', 'required', 'integer', 'exists:jabatan,id'],
        ];
    }
}
