<?php

namespace App\Http\Controllers;

use App\Enums\NotificationChannel;
use App\Enums\PaymentMethod;
use App\Repositories\OrderRepositoryInterface;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    // Controller somut sınıfı değil, arayüzü ister (Dependency Injection).
    public function __construct(
        private OrderService $service,
        private OrderRepositoryInterface $orders,
    ) {}

    public function index(): View
    {
        return view('orders.index', [
            'orders' => $this->orders->all(),
            'revenue' => $this->orders->totalRevenue(),
            'methods' => PaymentMethod::cases(),
            'channels' => NotificationChannel::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'notification_channel' => ['required', Rule::enum(NotificationChannel::class)],
        ]);

        $order = $this->service->place(
            $data['customer_name'],
            $data['customer_email'],
            (float) $data['amount'],
            PaymentMethod::from($data['payment_method']),
            NotificationChannel::from($data['notification_channel']),
        );

        return redirect()->route('orders.index')->with(
            'status',
            $order->status->value === 'paid'
                ? "Sipariş #{$order->id} oluşturuldu ve bildirim gönderildi."
                : "Sipariş #{$order->id} kaydedildi ancak ödeme başarısız."
        );
    }
}
