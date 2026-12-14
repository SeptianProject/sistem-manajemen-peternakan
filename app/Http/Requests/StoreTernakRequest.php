<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTernakRequest extends FormRequest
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
            'kode' => [
                'required',
                'string',
                'max:30',
                Rule::unique('ternak', 'kode')->where('client_id', $this->user()->client_id),
            ],
            'jenis_ternak_id' => ['required', 'integer', 'exists:jenis_ternak,id'],
            'kandang_id' => [
                'required',
                'integer',
                Rule::exists('kandang', 'id')->where('client_id', $this->user()->client_id),
            ],
            'jenis_kelamin' => ['required', 'in:jantan,betina'],
            'tgl_lahir' => ['required', 'date'],
            'status' => ['sometimes', 'required', 'in:aktif,terjual,mati'],
        ];
    }
}
