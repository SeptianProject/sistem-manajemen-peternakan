<?php

namespace App\Modules\Commerce\Contracts;

interface PaymentGateway
{
    /**
     * @return array{status: 'succeeded'|'failed', reference: string}
     */
    public function simulate(string $amount, string $method, string $outcome): array;
}
