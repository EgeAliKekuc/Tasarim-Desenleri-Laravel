<?php

namespace Tests\Unit;

use App\Enums\PaymentMethod;
use App\Payments\BankTransferPayment;
use App\Payments\CreditCardPayment;
use App\Payments\PaparaPayment;
use App\Payments\PaymentProcessor;
use PHPUnit\Framework\TestCase;

class PaymentStrategyTest extends TestCase
{
    public function test_credit_card_fee_is_two_and_half_percent(): void
    {
        $r = (new PaymentProcessor)->process(new CreditCardPayment, 1000);
        $this->assertTrue($r->success);
        $this->assertSame(25.0, $r->fee);
    }

    public function test_papara_fee_is_two_percent(): void
    {
        $r = (new PaymentProcessor)->process(new PaparaPayment, 100);
        $this->assertSame(2.0, $r->fee);
    }

    public function test_bank_transfer_has_no_fee_and_min_amount(): void
    {
        $p = new PaymentProcessor;
        $this->assertSame(0.0, $p->process(new BankTransferPayment, 100)->fee);
        $this->assertFalse($p->process(new BankTransferPayment, 5)->success);
    }

    public function test_credit_card_rejects_over_limit(): void
    {
        $this->assertFalse((new CreditCardPayment)->pay(60000)->success);
    }
}
