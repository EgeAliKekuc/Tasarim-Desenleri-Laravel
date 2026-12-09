<?php

namespace App\Payments;

/**
 * STRATEGY PATTERN - Strategy arayüzü.
 * Tüm ödeme algoritmaları aynı sözleşmeyi uygular, böylece değiştirilebilir olur.
 */
interface PaymentStrategy
{
    public function pay(float $amount): PaymentResult;

    public function name(): string;
}
