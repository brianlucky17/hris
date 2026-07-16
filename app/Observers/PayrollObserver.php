<?php

namespace App\Observers;

use App\Models\Payroll;

class PayrollObserver
{
    /**
     * Handle the Payroll "creating" event.
     */
    public function creating(Payroll $payroll): void
    {
        if (empty($payroll->payroll_code)) {
            $yearMonth = str_replace('-', '', substr($payroll->period_start, 0, 7));
            $companyCode = 'PRL';
            if ($payroll->company) {
                $companyCode = strtoupper(substr($payroll->company->name, 0, 3));
            }
            $count = Payroll::where('company_id', $payroll->company_id)
                ->where('period_start', $payroll->period_start)
                ->count() + 1;
            $suffix = str_pad($count, 4, '0', STR_PAD_LEFT);

            $payroll->payroll_code = "PAY-{$companyCode}-{$yearMonth}-{$suffix}";
        }
    }
}
