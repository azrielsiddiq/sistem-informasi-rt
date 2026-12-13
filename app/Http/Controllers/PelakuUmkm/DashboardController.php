<?php

namespace App\Http\Controllers\PelakuUmkm;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('pelaku_umkm.dashboard');
    }
}