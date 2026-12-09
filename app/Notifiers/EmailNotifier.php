<?php

namespace App\Notifiers;

use App\Mail\OrderCreatedMail;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class EmailNotifier implements Notifier
{
    public function send(Order $order): void
    {
        Mail::to($order->customer_email)->send(new OrderCreatedMail($order));
    }
}
