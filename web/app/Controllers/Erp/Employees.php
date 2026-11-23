<?php

namespace App\Controllers\Erp;

use App\Controllers\BaseController;

class Employees extends BaseController
{
    public function index(): string
    {
        $employees = db_connect()->table('usuarios')
            ->whereIn('rol', ['empleado', 'acceso', 'coordinador'])
            ->orderBy('nombre')
            ->get()
            ->getResultArray();

        return view('erp/employees/index', ['employees' => $employees]);
    }
}
