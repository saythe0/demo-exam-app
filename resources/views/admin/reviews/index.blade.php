@extends('layouts.app')

@section('title', 'Отзывы')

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
            <h1>Отзывы</h1>
            <div class="actions">
                <a class="btn btn-inline" href="{{ route('admin.reviews.create') }}">Создать отзыв</a>
                <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Админ-панель</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reviews.index') }}" class="filter-panel filter-panel-reviews">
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
                <label for="application_id">Заявка</label>
                <select id="application_id" name="application_id">
                    <option value="">Все заявки</option>
                    @foreach($applications as $application)
                        <option value="{{ $application->id }}" @selected((int) request('application_id') === $application->id)>
                            №{{ $application->id }} — {{ $application->user?->full_name ?? 'Пользователь удален' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="rating">Оценка</label>
                <select id="rating" name="rating">
                    <option value="">Любая</option>
                    @for($rating = 5; $rating >= 1; $rating--)
                        <option value="{{ $rating }}" @selected((int) request('rating') === $rating)>
                            {{ $rating }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="filter-panel__actions">
                <button class="btn btn-inline" type="submit">Применить</button>
                <a class="btn btn-secondary" href="{{ route('admin.reviews.index') }}">Сбросить</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table admin-table-reviews">
                <thead>
                    <tr>
                        <th><a href="{{ $sortLink('id') }}">ID</a></th>
                        <th>Заявка</th>
                        <th>Пользователь</th>
                        <th>Помещение</th>
                        <th><a href="{{ $sortLink('rating') }}">Оценка</a></th>
                        <th>Текст</th>
                        <th><a href="{{ $sortLink('created_at') }}">Дата создания</a></th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>№{{ $review->application_id }}</td>
                            <td>
                                <strong>{{ $review->user?->full_name ?? 'Пользователь удален' }}</strong>
                                @if($review->user)
                                    <span class="muted-text">{{ $review->user->login }}</span>
                                @endif
                            </td>
                            <td>{{ $review->application?->room?->title ?? 'Помещение удалено' }}</td>
                            <td>{{ $review->rating }}/5</td>
                            <td class="review-text-cell">{{ $review->text }}</td>
                            <td>{{ $review->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small" href="{{ route('admin.reviews.edit', $review) }}">Изменить</a>

                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-small btn-danger">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Отзывы не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $reviews->links() }}
    </section>
@endsection
