<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProduksiRequest extends FormRequest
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
            'ternak_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('ternak', 'id')->where('client_id', $this->user()->client_id),
            ],
            'jenis_produksi_id' => ['sometimes', 'required', 'integer', 'exists:jenis_produksi,id'],
            'kandang_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('kandang', 'id')->where('client_id', $this->user()->client_id),
            ],
            'tgl_produksi' => ['sometimes', 'required', 'date'],
            'jumlah' => ['sometimes', 'required', 'numeric', 'gt:0', 'max:99999999.99'],
        ];
    }
}
