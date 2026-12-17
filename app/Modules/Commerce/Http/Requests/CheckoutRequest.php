<?php

namespace App\Modules\Commerce\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() === null || $this->user()?->role === 'pengepul';
    }

    public function rules(): array
    {
        return [
            'checkout_token' => ['required', 'string', 'size:36'],
            'buyer_name' => ['required', 'string', 'max:100'],
            'buyer_phone' => ['required', 'string', 'max:20'],
            'delivery_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:bank_transfer,e_wallet,qris'],
            'simulation_outcome' => ['required', 'in:success,failed'],
        ];
    }
}
