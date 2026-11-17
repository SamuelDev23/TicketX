<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Home extends BaseController
{
    public function index(): RedirectResponse
    {
        if (session()->get('user_logged_in') && session()->get('erp_is_admin')) {
            return redirect()->route('erp-dashboard');
        }

        return redirect()->route('erp');
    }
}
