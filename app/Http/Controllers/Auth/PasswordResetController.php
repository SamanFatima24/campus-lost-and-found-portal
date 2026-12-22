<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse
    {
        Password::broker()->sendResetLink($request->safe()->only('email'));

        return back()
            ->withInput($request->safe()->only('email'))
            ->with('status', 'If an account exists for this email address, we will send a password reset link.');
    }

    public function showResetForm(Request $request, string $token): View
    {
        $email = $request->query('email');

        return view('auth.reset-password', [
            'token' => $token,
            'email' => is_string($email) ? $email : '',
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        $credentials = $request->safe()->only([
            'email',
            'token',
            'password',
            'password_confirmation',
        ]);

        $status = Password::broker()->reset(
            $credentials,
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Your password has been reset. You can now sign in.');
        }

        return back()
            ->withInput($request->safe()->only('email'))
            ->withErrors([
                'email' => 'This password reset link is invalid, expired, or already used. Request a new link to continue.',
            ]);
    }
}
