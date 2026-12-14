<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKesehatanRequest extends FormRequest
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
            'petugas_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('petugas', 'id')->where('client_id', $this->user()->client_id),
            ],
            'tindakan_id' => ['sometimes', 'nullable', 'integer', 'exists:tindakan,id'],
            'tgl_pemeriksaan' => ['sometimes', 'required', 'date'],
            'berat_badan' => ['sometimes', 'required', 'numeric', 'gt:0', 'max:99999.99'],
            'suhu_badan' => ['sometimes', 'required', 'numeric', 'gt:0', 'max:99.99'],
            'diagnosa' => ['sometimes', 'required', 'string'],
        ];
    }
}
