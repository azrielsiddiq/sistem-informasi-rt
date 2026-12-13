<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $role = $request->user()->role;

        switch ($role) {

            case 'ketua_rt':
                return redirect()->route('ketua_rt.dashboard');

            case 'bendahara':
                return redirect()->route('bendahara.dashboard');

            case 'sekretaris':
                return redirect()->route('sekretaris.dashboard');

            case 'seksi_keamanan':
                return redirect()->route('seksi_keamanan.dashboard');

            case 'seksi_kegiatan_humas':
                return redirect()->route('seksi_kegiatan_humas.dashboard');

            case 'warga':
                return redirect()->route('warga.dashboard');

            case 'pelaku_umkm':
                return redirect()->route('pelaku_umkm.dashboard');

            default:
                auth()->logout();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Role akun tidak dikenali.',
                    ]);
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
