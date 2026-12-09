<?php

namespace App\Enums;

use App\Payments\BankTransferPayment;
use App\Payments\CreditCardPayment;
use App\Payments\PaparaPayment;
use App\Payments\PaymentStrategy;

/**
 * Kullanıcının seçtiği ödeme yöntemini, somut Strategy sınıfına eşler.
 * Yeni bir yöntem eklemek = yeni bir case + yeni bir Strategy sınıfı.
 */
enum PaymentMethod: string
{
    case CreditCard = 'credit_card';
    case Papara = 'papara';
    case BankTransfer = 'bank_transfer';

    public function strategy(): PaymentStrategy
    {
        // app() kullanımı: bağımlılıkları Service Container (DI) çözer.
        return app(match ($this) {
            self::CreditCard => CreditCardPayment::class,
            self::Papara => PaparaPayment::class,
            self::BankTransfer => BankTransferPayment::class,
        });
    }

    public function label(): string
    {
        return match ($this) {
            self::CreditCard => 'Kredi Kartı',
            self::Papara => 'Papara',
            self::BankTransfer => 'Havale/EFT',
        };
    }
}
