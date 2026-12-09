<?php

namespace App\Models;

use App\Enums\NotificationChannel;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Observers\OrderObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(OrderObserver::class)] // OBSERVER PATTERN: Order'ı izleyen gözlemci kaydı
class Order extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'fee' => 'float',
            'payment_method' => PaymentMethod::class,
            'notification_channel' => NotificationChannel::class,
            'status' => OrderStatus::class,
        ];
    }
}
