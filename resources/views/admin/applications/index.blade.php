@extends('layouts.app')

@section('title', 'Заявки')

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
            <h1>Заявки</h1>
            <div class="actions">
                <a class="btn btn-inline" href="{{ route('admin.applications.create') }}">Создать заявку</a>
                <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Админ-панель</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.applications.index') }}" class="filter-panel filter-panel-applications">
            <div class="form-group">
                <label for="user">Пользователь</label>
                <input
                    id="user"
                    type="text"
                    name="user"
                    value="{{ request('user') }}"
                    placeholder="ФИО, логин или e-mail"
                >
            </div>

            <div class="form-group">
                <label for="status">Статус</label>
                <select id="status" name="status">
                    <option value="">Все статусы</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="room_id">Помещение</label>
                <select id="room_id" name="room_id">
                    <option value="">Все помещения</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" @selected((int) request('room_id') === $room->id)>
                            {{ $room->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="event_date">Дата конференции</label>
                <input id="event_date" type="date" name="event_date" value="{{ request('event_date') }}">
            </div>

            <div class="filter-panel__actions">
                <button class="btn btn-inline" type="submit">Применить</button>
                <a class="btn btn-secondary" href="{{ route('admin.applications.index') }}">Сбросить</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table admin-table-applications">
                <thead>
                    <tr>
                        <th><a href="{{ $sortLink('id') }}">ID</a></th>
                        <th>Пользователь</th>
                        <th>Контакты</th>
                        <th>Помещение</th>
                        <th><a href="{{ $sortLink('event_date') }}">Дата конференции</a></th>
                        <th>Оплата</th>
                        <th><a href="{{ $sortLink('status') }}">Статус</a></th>
                        <th><a href="{{ $sortLink('created_at') }}">Дата создания</a></th>
                        <th>Отзыв</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $application)
                        <tr>
                            <td>{{ $application->id }}</td>
                            <td>
                                <strong>{{ $application->user?->full_name ?? 'Пользователь удален' }}</strong>
                                @if($application->user)
                                    <span class="muted-text">{{ $application->user->login }}</span>
                                @endif
                            </td>
                            <td>
                                @if($application->user)
                                    <span>{{ $application->user->phone }}</span>
                                    <span class="muted-text">{{ $application->user->email }}</span>
                                @else
                                    Не указаны
                                @endif
                            </td>
                            <td>{{ $application->room?->title ?? 'Помещение удалено' }}</td>
                            <td>{{ $application->event_date->format('d.m.Y') }}</td>
                            <td>{{ $application->payment_method->label() }}</td>
                            <td>
                                <span class="status">{{ $application->status->label() }}</span>
                            </td>
                            <td>{{ $application->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                @if($application->review)
                                    {{ $application->review->rating }}/5
                                @else
                                    Нет
                                @endif
                            </td>
                            <td>
                                <div class="application-actions">
                                    <form method="POST" action="{{ route('admin.applications.status', $application) }}" class="status-form">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status">
                                            @foreach($statuses as $status)
                                                <option value="{{ $status->value }}" @selected($application->status === $status)>
                                                    {{ $status->label() }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="btn btn-small">Сохранить</button>
                                    </form>

                                    <div class="table-actions">
                                        <a class="btn btn-small" href="{{ route('admin.applications.edit', $application) }}">Изменить</a>

                                        <form method="POST" action="{{ route('admin.applications.destroy', $application) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-small btn-danger">Удалить</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">Заявки не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $applications->links() }}
    </section>
@endsection
