@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <section class="auth">
        <div class="auth__card">
            <h1>Вход</h1>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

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

                <button type="submit" class="btn">Войти</button>
            </form>

            <p class="auth__link">
                Еще не зарегистрированы?
                <a href="{{ route('register') }}">Регистрация</a>
            </p>
        </div>
    </section>
@endsection
