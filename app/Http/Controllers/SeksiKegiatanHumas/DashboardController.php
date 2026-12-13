<?php

namespace App\Http\Controllers\SeksiKegiatanHumas;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('seksi_kegiatan_humas.dashboard');
    }
}