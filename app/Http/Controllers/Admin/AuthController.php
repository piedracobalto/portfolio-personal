<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 5;

    private const MAX_LOGIN_ATTEMPTS_PER_IP = 15;

    private const LOGIN_DECAY_SECONDS = 60;

    /**
     * Hash válido para igualar tiempos cuando el usuario no existe.
     */
    private const DUMMY_PASSWORD_HASH = '$2y$12$wwXP3Ozvdo78tgAwp5dJV.fiWV68Ga2uJBYjEKNKK8JIC8aJq14vq';

    public function create(): View
    {
        return view('admin.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:255', 'regex:/^[^\s<>]+$/u'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'login.regex' => 'El usuario o email contiene caracteres no permitidos.',
            'password.max' => 'La contraseña es demasiado larga.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['login']).'|'.$request->ip());
        $ipKey = 'admin-login-ip|'.$request->ip();

        foreach ([
            $throttleKey => self::MAX_LOGIN_ATTEMPTS,
            $ipKey => self::MAX_LOGIN_ATTEMPTS_PER_IP,
        ] as $key => $maxAttempts) {
            if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
                $seconds = RateLimiter::availableIn($key);

                throw ValidationException::withMessages([
                    'login' => "Demasiados intentos. Intentá de nuevo en {$seconds} segundos.",
                ]);
            }
        }

        $user = User::query()
            ->where('username', $credentials['login'])
            ->orWhere('email', $credentials['login'])
            ->first();

        $passwordMatches = Hash::check(
            $credentials['password'],
            $user?->password ?? self::DUMMY_PASSWORD_HASH,
        );

        if ($user === null || ! $passwordMatches) {
            RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);
            RateLimiter::hit($ipKey, self::LOGIN_DECAY_SECONDS);

            throw ValidationException::withMessages([
                'login' => 'El usuario o la contraseña no coinciden.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        RateLimiter::clear($ipKey);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.dashboard');
    }
}
