<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // displays dashboard page (view)
    public function index()
    {
        return view('dashboard.index');
    }
}
