<?php

namespace App\Notifiers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class PushNotifier implements Notifier
{
    public function send(Order $order): void
    {
        Log::info("[PUSH] Sipariş #{$order->id} oluşturuldu ({$order->amount} TL).");
    }
}
