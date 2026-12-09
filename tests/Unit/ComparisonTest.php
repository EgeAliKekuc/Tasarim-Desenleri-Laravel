<?php

namespace Tests\Unit;

use App\Comparison\NaivePaymentService;
use App\Payments\BankTransferPayment;
use App\Payments\CreditCardPayment;
use App\Payments\PaparaPayment;
use PHPUnit\Framework\TestCase;

/** İki çözümün aynı sonucu verdiğini kanıtlar: fark tasarımda, davranışta değil. */
class ComparisonTest extends TestCase
{
    public function test_both_solutions_give_same_results(): void
    {
        $naive = new NaivePaymentService;
        $cases = [
            ['credit_card', new CreditCardPayment, 1000.0],
            ['credit_card', new CreditCardPayment, 60000.0],
            ['papara', new PaparaPayment, 250.0],
            ['bank_transfer', new BankTransferPayment, 500.0],
            ['bank_transfer', new BankTransferPayment, 5.0],
        ];

        foreach ($cases as [$key, $strategy, $amount]) {
            $a = $naive->pay($key, $amount);
            $b = $strategy->pay($amount);
            $this->assertSame($a['success'], $b->success, "$key $amount success");
            $this->assertSame($a['fee'], $b->fee, "$key $amount fee");
        }
    }
}
