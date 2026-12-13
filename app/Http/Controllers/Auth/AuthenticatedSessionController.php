<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    // Demo accounts created by UserSeeder: super admin and one admin per branch
    private const DEMO_EMAILS = [
        'super_admin@tijaraterp.com',
        'admin@tijaraterp.com',
        'admin2@tijaraterp.com',
    ];

    private const DEMO_PASSWORD = '12345678';

    /**
     * Display the login view.
     */
    public function create(): View
    {
        $demoUsers = config('app.demo_login')
            ? User::with('branch')->active()->whereIn('email', self::DEMO_EMAILS)->orderBy('branch_id')->get()
            : collect();

        return view('auth.login', [
            'demoUsers' => $demoUsers,
            'demoPassword' => self::DEMO_PASSWORD,
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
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
