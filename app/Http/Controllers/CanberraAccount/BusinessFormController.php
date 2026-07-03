<?php

namespace App\Http\Controllers\CanberraAccount;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class BusinessFormController extends Controller
{
    public function __invoke(): View
    {
        return view('canberra-account.business-form');
    }
}
