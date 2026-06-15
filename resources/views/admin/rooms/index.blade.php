@extends('layouts.app')

@section('title', 'Помещения')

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
            <h1>Помещения</h1>
            <a class="btn btn-inline" href="{{ route('admin.rooms.create') }}">Создать помещение</a>
        </div>

        <form method="GET" action="{{ route('admin.rooms.index') }}" class="filter-panel filter-panel-rooms">
            <div class="form-group">
                <label for="search">Поиск</label>
                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Название помещения"
                >
            </div>

            <div class="form-group">
                <label for="price_from">Цена от</label>
                <input
                    id="price_from"
                    type="number"
                    name="price_from"
                    value="{{ request('price_from') }}"
                    min="0"
                    step="0.01"
                >
            </div>

            <div class="form-group">
                <label for="price_to">Цена до</label>
                <input
                    id="price_to"
                    type="number"
                    name="price_to"
                    value="{{ request('price_to') }}"
                    min="0"
                    step="0.01"
                >
            </div>

            <div class="filter-panel__actions">
                <button class="btn btn-inline" type="submit">Применить</button>
                <a class="btn btn-secondary" href="{{ route('admin.rooms.index') }}">Сбросить</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th><a href="{{ $sortLink('id') }}">ID</a></th>
                        <th><a href="{{ $sortLink('title') }}">Название</a></th>
                        <th><a href="{{ $sortLink('price') }}">Стоимость</a></th>
                        <th>Заявки</th>
                        <th><a href="{{ $sortLink('created_at') }}">Дата создания</a></th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rooms as $room)
                        <tr>
                            <td>{{ $room->id }}</td>
                            <td>{{ $room->title }}</td>
                            <td>
                                @if($room->price !== null)
                                    {{ number_format((float) $room->price, 2, ',', ' ') }} ₽
                                @else
                                    Не указана
                                @endif
                            </td>
                            <td>{{ $room->applications_count }}</td>
                            <td>{{ $room->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small" href="{{ route('admin.rooms.edit', $room) }}">Изменить</a>

                                    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-small btn-danger"
                                            @disabled($room->applications_count > 0)
                                        >
                                            Удалить
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Помещения не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $rooms->links() }}
    </section>
@endsection
