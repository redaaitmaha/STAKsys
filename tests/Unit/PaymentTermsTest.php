<?php

namespace Tests\Unit;

use App\Support\PaymentTerms;
use PHPUnit\Framework\TestCase;

class PaymentTermsTest extends TestCase
{
    public function test_net_terms_cross_a_leap_day(): void
    {
        $this->assertSame('2024-03-01', PaymentTerms::dueDate('net_7', '2024-02-23'));
    }

    public function test_on_receipt_is_due_on_the_issue_date(): void
    {
        $this->assertSame('2026-12-31', PaymentTerms::dueDate('on_receipt', '2026-12-31'));
    }

    public function test_an_unrecognized_term_leaves_the_due_date_unset(): void
    {
        $this->assertNull(PaymentTerms::dueDate('unknown', '2026-12-31'));
    }
}
