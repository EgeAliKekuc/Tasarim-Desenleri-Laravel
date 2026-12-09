<?php

namespace App\Notifiers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

/** Gerçek SMS servisi yerine log'a yazan simülasyon. */
class SmsNotifier implements Notifier
{
    public function send(Order $order): void
    {
        Log::info("[SMS] {$order->customer_name}, #{$order->id} numaralı siparişiniz alındı.");
    }
}
