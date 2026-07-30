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
    public function create(Request $request): View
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

        $intendedUrl = session()->get('url.intended');

        // Automatically redirect to proper dashboard based on User Role & Permissions
        if ($request->user()->hasRole('employee')) {
            if ($intendedUrl && str_contains($intendedUrl, '/my')) {
                return redirect()->intended(route('employee.dashboard', absolute: false));
            }
            session()->forget('url.intended');
            return redirect()->route('employee.dashboard');
        }

        if ($intendedUrl && !str_contains($intendedUrl, '/my')) {
            return redirect()->intended(route('dashboard', absolute: false));
        }
        session()->forget('url.intended');
        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
