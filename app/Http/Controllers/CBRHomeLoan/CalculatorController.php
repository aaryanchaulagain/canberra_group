<?php

namespace App\Http\Controllers\CBRHomeLoan;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\RendersSiteViews;
use Illuminate\Contracts\View\View;

class CalculatorController extends Controller
{
    use RendersSiteViews;

    public function index(): View
    {
        return $this->siteView('calculators.index');
    }

    public function borrowingPower(): View
    {
        return $this->siteView('calculators.borrowing-power');
    }

    public function loanRepayment(): View
    {
        return $this->siteView('calculators.loan-repayment');
    }

    public function refinanceSavings(): View
    {
        return $this->siteView('calculators.refinance-savings');
    }
}
