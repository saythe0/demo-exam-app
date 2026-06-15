@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
    <section class="dashboard">
        <h1>Личный кабинет</h1>

        <div class="profile-card">
            <div class="profile-card__header">
                <div>
                    <span class="profile-card__eyebrow">Профиль</span>
                    <h2>{{ auth()->user()->full_name }}</h2>
                </div>
                <span class="status">{{ auth()->user()->role->label() }}</span>
            </div>

            <dl class="profile-data">
                <div>
                    <dt>Логин</dt>
                    <dd>{{ auth()->user()->login }}</dd>
                </div>
                <div>
                    <dt>E-mail</dt>
                    <dd>{{ auth()->user()->email }}</dd>
                </div>
                <div>
                    <dt>Телефон</dt>
                    <dd>{{ auth()->user()->phone }}</dd>
                </div>
                <div>
                    <dt>Дата регистрации</dt>
                    <dd>{{ auth()->user()->created_at->format('d.m.Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        <div class="actions">
            <a class="btn btn-link" href="{{ route('applications.create') }}">Создать заявку</a>
            <a class="btn btn-secondary" href="{{ route('applications.index') }}">Мои заявки</a>
            @if(auth()->user()->role === \App\Enums\UserRoleEnum::Admin)
                <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Админ-панель</a>
            @endif
        </div>
    </section>
@endsection
