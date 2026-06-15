<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRoleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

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
            'role' => ['required', Rule::enum(UserRoleEnum::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры.',
            'password.confirmed' => 'Пароли не совпадают.',
            'role.required' => 'Выберите роль.',
        ];
    }
}
