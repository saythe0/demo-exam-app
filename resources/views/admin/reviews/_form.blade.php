@csrf

<div class="form-grid">
    <div class="form-group form-group-wide">
        <label for="application_id">Заявка</label>
        <select id="application_id" name="application_id">
            <option value="">Выберите заявку</option>
            @foreach($applications as $application)
                <option value="{{ $application->id }}" @selected((int) old('application_id', $review->application_id ?? 0) === $application->id)>
                    №{{ $application->id }}
                    — {{ $application->user?->full_name ?? 'Пользователь удален' }}
                    — {{ $application->room?->title ?? 'Помещение удалено' }}
                    — {{ $application->event_date->format('d.m.Y') }}
                </option>
            @endforeach
        </select>
        @error('application_id') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="rating">Оценка</label>
        <select id="rating" name="rating">
            <option value="">Выберите оценку</option>
            @for($rating = 5; $rating >= 1; $rating--)
                <option value="{{ $rating }}" @selected((int) old('rating', $review->rating ?? 0) === $rating)>
                    {{ $rating }}
                </option>
            @endfor
        </select>
        @error('rating') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group form-group-wide">
        <label for="text">Текст отзыва</label>
        <textarea id="text" name="text" rows="6">{{ old('text', $review->text ?? '') }}</textarea>
        @error('text') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-inline">{{ $submitText }}</button>
    <a class="btn btn-secondary" href="{{ route('admin.reviews.index') }}">Отмена</a>
</div>
