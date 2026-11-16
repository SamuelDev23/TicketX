<?php

namespace App\Controllers\Erp;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        return view('erp/dashboard');
    }
}
