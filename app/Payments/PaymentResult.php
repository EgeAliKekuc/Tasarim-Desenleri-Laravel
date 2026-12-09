<?php

namespace App\Payments;

/** Ödeme işleminin sonucunu taşıyan değişmez (immutable) değer nesnesi. */
final readonly class PaymentResult
{
    public function __construct(
        public bool $success,
        public ?string $transactionId = null,
        public float $fee = 0.0,
        public ?string $message = null,
    ) {}
}
