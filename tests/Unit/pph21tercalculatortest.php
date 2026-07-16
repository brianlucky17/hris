<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Modules\Payroll\Services\PPh21TerCalculator;

class PPh21TerCalculatorTest extends TestCase
{
    protected PPh21TerCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new PPh21TerCalculator();
    }

    public function test_it_correctly_categorizes_ptkp_status()
    {
        $this->assertEquals('A', $this->calculator->getTerCategory('TK/0'));
        $this->assertEquals('A', $this->calculator->getTerCategory('TK/1'));
        $this->assertEquals('A', $this->calculator->getTerCategory('K/0'));

        $this->assertEquals('B', $this->calculator->getTerCategory('TK/2'));
        $this->assertEquals('B', $this->calculator->getTerCategory('K/2'));

        $this->assertEquals('C', $this->calculator->getTerCategory('K/3'));
    }

    public function test_it_computes_correct_tax_rates_for_category_a()
    {
        // Category A, income <= 5,400,000 should be 0%
        $this->assertEquals(0.0, $this->calculator->getTerRate('A', 5000000));

        // Category A, income 6,000,000 should be 0.75%
        $this->assertEquals(0.0075, $this->calculator->getTerRate('A', 6000000));

        // Category A, income 8,000,000 should be 1.5%
        $this->assertEquals(0.015, $this->calculator->getTerRate('A', 8000000));
    }

    public function test_it_calculates_correct_tax_amount()
    {
        // TK/0 (Category A) with 6,000,000 Gross Income
        // Tax rate = 0.75% -> 0.0075 * 6,000,000 = 45,000
        $tax = $this->calculator->calculatePPh21(6000000, 'TK/0');
        $this->assertEquals(45000, $tax);
    }
}
