<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTernakRequest extends FormRequest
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
                'sometimes',
                'required',
                'string',
                'max:30',
                Rule::unique('ternak', 'kode')
                    ->where('client_id', $this->user()->client_id)
                    ->ignore($this->route('ternak')->id),
            ],
            'jenis_ternak_id' => ['sometimes', 'required', 'integer', 'exists:jenis_ternak,id'],
            'kandang_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('kandang', 'id')->where('client_id', $this->user()->client_id),
            ],
            'jenis_kelamin' => ['sometimes', 'required', 'in:jantan,betina'],
            'tgl_lahir' => ['sometimes', 'required', 'date'],
            'status' => ['sometimes', 'required', 'in:aktif,terjual,mati'],
        ];
    }
}
