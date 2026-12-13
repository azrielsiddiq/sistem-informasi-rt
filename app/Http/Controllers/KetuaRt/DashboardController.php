<?php

namespace App\Http\Controllers\KetuaRt;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('ketua_rt.dashboard');
    }
}