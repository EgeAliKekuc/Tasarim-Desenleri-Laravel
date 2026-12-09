<?php

namespace App\Payments;

use Illuminate\Support\Str;

/** Somut strateji 1: %2.5 komisyonlu kredi kartı ödemesi (simülasyon). */
class CreditCardPayment implements PaymentStrategy
{
    private const LIMIT = 50000.0;

    public function pay(float $amount): PaymentResult
    {
        if ($amount > self::LIMIT) {
            return new PaymentResult(false, message: 'Kart limiti aşıldı.');
        }

        return new PaymentResult(
            success: true,
            transactionId: 'CC-'.Str::upper(Str::random(8)),
            fee: round($amount * 0.025, 2),
        );
    }

    public function name(): string
    {
        return 'Kredi Kartı';
    }
}
