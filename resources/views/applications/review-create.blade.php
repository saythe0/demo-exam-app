@extends('layouts.app')

@section('title', 'Оставить отзыв')

@section('content')
    <section class="form-page">
        <div class="form-card">
            <h1>Оставить отзыв</h1>

            <div class="card card-compact">
                <p><strong>Заявка:</strong> №{{ $application->id }}</p>
                <p><strong>Помещение:</strong> {{ $application->room?->title ?? 'Не указано' }}</p>
                <p><strong>Дата конференции:</strong> {{ $application->event_date->format('d.m.Y') }}</p>
            </div>

            <form method="POST" action="{{ route('applications.review.store', $application) }}">
                @csrf

                <div class="form-group">
                    <label>Оценка</label>
                    <div class="rating-control">
                        @for($rating = 5; $rating >= 1; $rating--)
                            <input
                                class="rating-control__input"
                                type="radio"
                                id="rating-{{ $rating }}"
                                name="rating"
                                value="{{ $rating }}"
                                @checked((int) old('rating') === $rating)
                            >
                            <label class="rating-control__item" for="rating-{{ $rating }}">
                                ★
                            </label>
                        @endfor
                    </div>
                    <p class="rating-hint">Выберите оценку от 1 до 5</p>
                    @error('rating') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="text">Текст отзыва</label>
                    <textarea id="text" name="text" rows="6">{{ old('text') }}</textarea>
                    @error('text') <span class="error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn">Сохранить отзыв</button>
            </form>
        </div>
    </section>
@endsection
