<?php

namespace App\Modules\Commerce\Payments;

use App\Modules\Commerce\Contracts\PaymentGateway;
use Illuminate\Support\Str;

class SimulatedPaymentGateway implements PaymentGateway
{
    public function simulate(string $amount, string $method, string $outcome): array
    {
        return [
            'status' => match ($outcome) {
                'success' => 'succeeded',
                'failed' => 'failed',
            },
            'reference' => 'SIM-'.Str::upper(Str::random(12)),
        ];
    }
}
