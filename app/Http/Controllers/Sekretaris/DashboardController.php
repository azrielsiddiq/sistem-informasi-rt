<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('sekretaris.dashboard');
    }
}