<?php

namespace App\Payments;

/**
 * STRATEGY PATTERN - Context (bağlam) sınıfı.
 * Hangi stratejinin çalışacağını bilmez; yalnızca arayüze güvenir.
 */
class PaymentProcessor
{
    public function process(PaymentStrategy $strategy, float $amount): PaymentResult
    {
        return $strategy->pay($amount);
    }
}
