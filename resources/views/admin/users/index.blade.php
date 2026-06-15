@extends('layouts.app')

@section('title', 'Пользователи')

@php
    $nextDirection = $direction === 'asc' ? 'desc' : 'asc';

    $sortLink = function (string $field) use ($sort, $direction, $nextDirection) {
        return request()->fullUrlWithQuery([
            'sort' => $field,
            'direction' => $sort === $field ? $nextDirection : 'asc',
            'page' => null,
        ]);
    };
@endphp

@section('content')
    <section class="admin-page">
        <div class="page-heading">
            <h1>Пользователи</h1>
            <a class="btn btn-inline" href="{{ route('admin.users.create') }}">Создать пользователя</a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-panel">
            <div class="form-group">
                <label for="search">Поиск</label>
                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="ФИО, логин или e-mail"
                >
            </div>

            <div class="form-group">
                <label for="role">Роль</label>
                <select id="role" name="role">
                    <option value="">Все роли</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->value }}" @selected(request('role') === $role->value)>
                            {{ $role->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-panel__actions">
                <button class="btn btn-inline" type="submit">Применить</button>
                <a class="btn btn-secondary" href="{{ route('admin.users.index') }}">Сбросить</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th><a href="{{ $sortLink('id') }}">ID</a></th>
                        <th><a href="{{ $sortLink('full_name') }}">ФИО</a></th>
                        <th>Телефон</th>
                        <th><a href="{{ $sortLink('email') }}">E-mail</a></th>
                        <th><a href="{{ $sortLink('login') }}">Логин</a></th>
                        <th><a href="{{ $sortLink('role') }}">Роль</a></th>
                        <th><a href="{{ $sortLink('created_at') }}">Дата регистрации</a></th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->full_name }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->login }}</td>
                            <td>
                                <span class="status">{{ $user->role->label() }}</span>
                            </td>
                            <td>{{ $user->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small" href="{{ route('admin.users.edit', $user) }}">Изменить</a>

                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-small btn-danger"
                                            @disabled($user->is(auth()->user()))
                                        >
                                            Удалить
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Пользователи не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </section>
@endsection
