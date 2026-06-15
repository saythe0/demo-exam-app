<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'full_name' => $request->input('full_name'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'login' => $request->input('login'),
            'password' => $request->input('password'),
            'role' => UserRoleEnum::User,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('cabinet')
            ->with('success', 'Регистрация успешно завершена.');
    }
}
