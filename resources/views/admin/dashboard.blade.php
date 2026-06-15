@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
    <section class="admin-page">
        <div class="page-heading">
            <h1>Админ-панель</h1>
        </div>

        <div class="admin-dashboard">
            <a class="admin-dashboard__item" href="{{ route('admin.users.index') }}">
                <span class="admin-dashboard__title">Пользователи</span>
                <span class="admin-dashboard__text">Создание, редактирование, удаление, фильтрация и сортировка пользователей.</span>
            </a>

            <a class="admin-dashboard__item" href="{{ route('admin.rooms.index') }}">
                <span class="admin-dashboard__title">Помещения</span>
                <span class="admin-dashboard__text">Создание, редактирование, удаление, фильтрация и сортировка помещений.</span>
            </a>

            <a class="admin-dashboard__item" href="{{ route('admin.applications.index') }}">
                <span class="admin-dashboard__title">Заявки</span>
                <span class="admin-dashboard__text">Просмотр всех заявок, фильтрация, сортировка и изменение статусов.</span>
            </a>

            <a class="admin-dashboard__item" href="{{ route('admin.reviews.index') }}">
                <span class="admin-dashboard__title">Отзывы</span>
                <span class="admin-dashboard__text">Создание, редактирование, удаление, фильтрация и сортировка отзывов.</span>
            </a>
        </div>
    </section>
@endsection
