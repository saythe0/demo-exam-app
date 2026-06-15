<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'login' => [
                'required',
                'string',
                'min:6',
                'max:50',
                'regex:/^[A-Za-z0-9]+$/',
                'unique:users,login',
            ],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры.',
            'password.confirmed' => 'Пароли не совпадают.',
        ];
    }
}
