@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
    <section class="dashboard">
        <h1>Личный кабинет</h1>

        <div class="card">
            <p><strong>ФИО:</strong> {{ auth()->user()->full_name }}</p>
            <p><strong>Логин:</strong> {{ auth()->user()->login }}</p>
            <p><strong>E-mail:</strong> {{ auth()->user()->email }}</p>
        </div>

        <div class="actions">
            <a class="btn btn-link" href="{{ route('applications.create') }}">Создать заявку</a>
            <a class="btn btn-secondary" href="{{ route('applications.index') }}">Мои заявки</a>
        </div>
    </section>
@endsection
