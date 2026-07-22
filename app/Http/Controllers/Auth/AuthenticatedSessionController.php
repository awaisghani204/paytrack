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
        return view('auth.login', [
            'isEmployee' => $request->routeIs('employee.login')
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();
        $loginType = $request->input('login_type');

        // Prevent cross-portal logins
        if ($loginType === 'employee' && !$user->hasRole('employee')) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return back()->withErrors(['email' => 'This portal is for employees only. Please use the HR login portal.'])->onlyInput('email');
        }

        if ($loginType === 'hr' && $user->hasRole('employee')) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return back()->withErrors(['email' => 'This portal is for HR/Admins only. Please use the Employee login portal.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        $intendedUrl = session()->get('url.intended');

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
        $user = $request->user();
        $isEmployee = $user && ($user->hasRole('employee') || $user->employee !== null);

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect($isEmployee ? route('employee.login') : '/');
    }
}
