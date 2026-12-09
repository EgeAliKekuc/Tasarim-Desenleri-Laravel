<?php

namespace App\Comparison;

use InvalidArgumentException;

/**
 * KARŞILAŞTIRMA - Design Pattern KULLANILMAYAN çözüm.
 * Aynı iş (ödeme + komisyon hesabı) tek sınıfta if/else/switch ile çözülür.
 * Yeni yöntem eklemek için bu sınıfın İÇİNİ değiştirmek gerekir (Open/Closed ihlali).
 */
class NaivePaymentService
{
    public function pay(string $method, float $amount): array
    {
        if ($method === 'credit_card') {
            if ($amount > 50000) {
                return ['success' => false, 'fee' => 0.0, 'message' => 'Kart limiti aşıldı.'];
            }
            return ['success' => true, 'fee' => round($amount * 0.025, 2), 'message' => null];
        } elseif ($method === 'papara') {
            return ['success' => true, 'fee' => round($amount * 0.02, 2), 'message' => null];
        } elseif ($method === 'bank_transfer') {
            if ($amount < 10) {
                return ['success' => false, 'fee' => 0.0, 'message' => 'Havale için minimum tutar 10 TL.'];
            }
            return ['success' => true, 'fee' => 0.0, 'message' => null];
        }

        throw new InvalidArgumentException("Bilinmeyen ödeme yöntemi: $method");
    }
}
