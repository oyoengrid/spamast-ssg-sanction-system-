<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('dashboards.admin');
    }

    public function officer()
    {
        return view('dashboards.officer');
    }

    public function adviser()
    {
        return view('dashboards.adviser');
    }

    public function student()
    {
        return view('dashboards.student');
    }
}
