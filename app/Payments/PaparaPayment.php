<?php

namespace App\Payments;

use Illuminate\Support\Str;

/** Somut strateji 2: %2 komisyonlu Papara (e-cüzdan) ödemesi (simülasyon). */
class PaparaPayment implements PaymentStrategy
{
    public function pay(float $amount): PaymentResult
    {
        return new PaymentResult(
            success: true,
            transactionId: 'PA-'.Str::upper(Str::random(8)),
            fee: round($amount * 0.02, 2),
        );
    }

    public function name(): string
    {
        return 'Papara';
    }
}
