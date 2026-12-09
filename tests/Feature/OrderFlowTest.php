<?php

namespace Tests\Feature;

use App\Enums\NotificationChannel;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Mail\OrderCreatedMail;
use App\Models\Order;
use App\Notifiers\EmailNotifier;
use App\Notifiers\NotifierFactory;
use App\Notifiers\PushNotifier;
use App\Notifiers\SmsNotifier;
use App\Repositories\EloquentOrderRepository;
use App\Repositories\OrderRepositoryInterface;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_container_resolves_repository_interface(): void
    {
        $this->assertInstanceOf(EloquentOrderRepository::class, app(OrderRepositoryInterface::class));
    }

    public function test_factory_returns_correct_notifier(): void
    {
        $f = new NotifierFactory;
        $this->assertInstanceOf(EmailNotifier::class, $f->make(NotificationChannel::Email));
        $this->assertInstanceOf(SmsNotifier::class, $f->make(NotificationChannel::Sms));
        $this->assertInstanceOf(PushNotifier::class, $f->make(NotificationChannel::Push));
    }

    public function test_paid_order_triggers_observer_and_sends_email(): void
    {
        Mail::fake();

        $order = app(OrderService::class)->place(
            'Ali Veli', 'ali@example.com', 1000, PaymentMethod::CreditCard, NotificationChannel::Email
        );

        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertSame(25.0, $order->fee);
        Mail::assertSent(OrderCreatedMail::class, fn ($m) => $m->hasTo('ali@example.com'));
    }

    public function test_failed_payment_does_not_notify(): void
    {
        Mail::fake();

        $order = app(OrderService::class)->place(
            'Ali Veli', 'ali@example.com', 60000, PaymentMethod::CreditCard, NotificationChannel::Email
        );

        $this->assertSame(OrderStatus::PaymentFailed, $order->status);
        Mail::assertNothingSent();
    }

    public function test_repository_total_revenue_counts_only_paid(): void
    {
        Mail::fake();
        $service = app(OrderService::class);
        $service->place('A', 'a@x.com', 100, PaymentMethod::BankTransfer, NotificationChannel::Push);
        $service->place('B', 'b@x.com', 60000, PaymentMethod::CreditCard, NotificationChannel::Push);

        $this->assertSame(100.0, app(OrderRepositoryInterface::class)->totalRevenue());
        $this->assertCount(2, app(OrderRepositoryInterface::class)->all());
    }

    public function test_http_flow(): void
    {
        Mail::fake();

        $this->post('/orders', [
            'customer_name' => 'Ayşe', 'customer_email' => 'ayse@example.com', 'amount' => '250',
            'payment_method' => 'papara', 'notification_channel' => 'email',
        ])->assertRedirect('/orders');

        $this->assertDatabaseCount('orders', 1);
        $this->get('/orders')->assertOk()->assertSee('Ayşe');
        Mail::assertSent(OrderCreatedMail::class);
    }

    public function test_validation_rejects_bad_payment_method(): void
    {
        $this->post('/orders', [
            'customer_name' => 'X', 'customer_email' => 'x@x.com', 'amount' => '10',
            'payment_method' => 'bitcoin', 'notification_channel' => 'email',
        ])->assertSessionHasErrors('payment_method');
    }
}
