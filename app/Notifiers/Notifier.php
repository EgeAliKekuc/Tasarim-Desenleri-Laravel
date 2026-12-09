<?php

namespace App\Notifiers;

use App\Models\Order;

/** Ürün arayüzü: tüm bildirim kanalları aynı metodu sunar. */
interface Notifier
{
    public function send(Order $order): void;
}
