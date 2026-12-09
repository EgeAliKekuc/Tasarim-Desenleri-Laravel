<?php

namespace App\Observers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Notifiers\NotifierFactory;

/**
 * OBSERVER PATTERN - Order modeli (Subject) "created" olayını yayınlar,
 * bu sınıf (Observer) sipariş koduna dokunmadan müşteriyi bilgilendirir.
 */
class OrderObserver
{
    public function __construct(private NotifierFactory $factory) {}

    public function created(Order $order): void
    {
        if ($order->status !== OrderStatus::Paid) {
            return; // ödemesi başarısız siparişe "alındı" bildirimi gönderilmez
        }

        $this->factory->make($order->notification_channel)->send($order);
    }
}
