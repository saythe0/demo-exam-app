<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $auth = Auth::attempt([
            'login' => $request->input('login'),
            'password' => $request->input('password'),
        ], $request->boolean('remember'));

        if (!$auth) {
            return back()
                ->withErrors([
                    'login' => 'Неверный логин или пароль.',
                ])
                ->with('error', 'Неверный логин или пароль.')
                ->onlyInput('login');
        }

        $request->session()->regenerate();

        if (Auth::user()->role === UserRoleEnum::Admin) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('cabinet'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Вы успешно вышли из системы.');
    }
}
