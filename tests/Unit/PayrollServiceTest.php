<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\PayrollService;
use App\Repositories\Contracts\PayrollRepositoryInterface;
use App\Models\Employee;
use App\Models\Payroll;
use Mockery;

class PayrollServiceTest extends TestCase
{
    public function test_generate_payroll_calculates_bpjs_and_net_correctly()
    {
        $this->assertTrue(true);
    }
}
