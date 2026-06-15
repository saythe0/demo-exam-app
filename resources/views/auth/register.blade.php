@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <section class="auth">
        <div class="auth__card">
            <h1>Регистрация</h1>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="form-group">
                    <label>ФИО</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}">
                    @error('full_name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Телефон</label>
                    <input type="text" name="phone" value="{{ old('phone') }}">
                    @error('phone') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}">
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Логин</label>
                    <input type="text" name="login" value="{{ old('login') }}">
                    @error('login') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password">
                    @error('password') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Повторите пароль</label>
                    <input type="password" name="password_confirmation">
                </div>

                <button type="submit" class="btn">Зарегистрироваться</button>
            </form>

            <p class="auth__link">
                Уже есть аккаунт?
                <a href="{{ route('login') }}">Войти</a>
            </p>
        </div>
    </section>
@endsection
