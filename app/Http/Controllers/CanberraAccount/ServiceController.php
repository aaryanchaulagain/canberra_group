<?php

namespace App\Http\Controllers\CanberraAccount;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('canberra-account.services');
    }

    public function show(string $service): View
    {
        $view = 'canberra-account.services.'.$service;

        abort_unless(view()->exists($view), 404);

        return view($view);
    }
}
