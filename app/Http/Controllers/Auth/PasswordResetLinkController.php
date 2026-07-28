<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(Request $request): View
    {
        $isEmployee = $request->query('type') === 'employee' 
            || str_contains($request->headers->get('referer', ''), 'employee-login');

        return view('auth.forgot-password', [
            'isEmployee' => $isEmployee,
        ]);
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        $loginType = $request->input('login_type') ?? $request->input('type') ?? 'hr';

        return $status == Password::RESET_LINK_SENT
            ? redirect()->route('password.verify.notice', [
                'email' => $request->email,
                'type' => $loginType,
            ])->with('status', __($status))
            : back()->withInput($request->only('email'))
                ->withErrors(['email' => __($status)]);
    }

    /**
     * Display the verify email page after sending reset link.
     */
    public function showVerify(Request $request): View
    {
        $isEmployee = $request->query('type') === 'employee';
        $email = $request->query('email');

        return view('auth.verify-email-reset', [
            'isEmployee' => $isEmployee,
            'email' => $email,
            'status' => session('status'),
        ]);
    }
}
