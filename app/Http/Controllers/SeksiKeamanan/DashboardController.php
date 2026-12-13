<?php

namespace App\Http\Controllers\SeksiKeamanan;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('seksi_keamanan.dashboard');
    }
}