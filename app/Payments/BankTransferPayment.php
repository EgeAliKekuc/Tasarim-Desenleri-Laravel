<?php

namespace App\Payments;

use Illuminate\Support\Str;

/** Somut strateji 3: komisyonsuz havale/EFT (simülasyon). Minimum tutar 10 TL. */
class BankTransferPayment implements PaymentStrategy
{
    public function pay(float $amount): PaymentResult
    {
        if ($amount < 10) {
            return new PaymentResult(false, message: 'Havale için minimum tutar 10 TL.');
        }

        return new PaymentResult(true, 'BT-'.Str::upper(Str::random(8)));
    }

    public function name(): string
    {
        return 'Havale/EFT';
    }
}
