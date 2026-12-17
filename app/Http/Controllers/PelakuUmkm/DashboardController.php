<?php

namespace App\Http\Controllers\PelakuUmkm;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $umkm = Umkm::withCount('produks')
            ->where('user_id', Auth::id())
            ->first();

        $totalProduk = $umkm?->produks_count ?? 0;

        return view('pelaku_umkm.dashboard', compact('umkm', 'totalProduk'));
    }
}
