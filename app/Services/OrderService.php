<?php

namespace App\Services;

use App\Enums\NotificationChannel;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Payments\PaymentProcessor;
use App\Repositories\OrderRepositoryInterface;

/**
 * Dört deseni bir araya getirir:
 *  - Repository : veri erişimi (arayüz üzerinden, DI ile enjekte edilir)
 *  - Strategy   : ödeme algoritması seçimi
 *  - Observer   : kayıt sonrası bildirim (Order modeli üzerinden otomatik)
 *  - Factory    : bildirim nesnesi üretimi (Observer içinde kullanılır)
 */
class OrderService
{
    public function __construct(
        private OrderRepositoryInterface $orders,
        private PaymentProcessor $payments,
    ) {}

    public function place(
        string $customerName,
        string $customerEmail,
        float $amount,
        PaymentMethod $method,
        NotificationChannel $channel,
    ): Order {
        $result = $this->payments->process($method->strategy(), $amount);

        return $this->orders->create([
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'amount' => $amount,
            'fee' => $result->fee,
            'payment_method' => $method,
            'notification_channel' => $channel,
            'status' => $result->success ? OrderStatus::Paid : OrderStatus::PaymentFailed,
            'transaction_id' => $result->transactionId,
        ]);
    }
}
