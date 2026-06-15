@csrf

<div class="form-grid">
    <div class="form-group">
        <label for="user_id">Пользователь</label>
        <select id="user_id" name="user_id">
            <option value="">Выберите пользователя</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" @selected((int) old('user_id', $application->user_id ?? 0) === $user->id)>
                    {{ $user->full_name }} ({{ $user->login }})
                </option>
            @endforeach
        </select>
        @error('user_id') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="room_id">Помещение</label>
        <select id="room_id" name="room_id">
            <option value="">Выберите помещение</option>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}" @selected((int) old('room_id', $application->room_id ?? 0) === $room->id)>
                    {{ $room->title }}
                </option>
            @endforeach
        </select>
        @error('room_id') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="event_date">Дата конференции</label>
        <input
            id="event_date"
            type="date"
            name="event_date"
            value="{{ old('event_date', isset($application) ? $application->event_date->toDateString() : '') }}"
        >
        @error('event_date') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="payment_method">Способ оплаты</label>
        <select id="payment_method" name="payment_method">
            <option value="">Выберите способ оплаты</option>
            @foreach($paymentMethods as $paymentMethod)
                <option value="{{ $paymentMethod->value }}" @selected(old('payment_method', isset($application) ? $application->payment_method->value : '') === $paymentMethod->value)>
                    {{ $paymentMethod->label() }}
                </option>
            @endforeach
        </select>
        @error('payment_method') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="status">Статус</label>
        <select id="status" name="status">
            <option value="">Выберите статус</option>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', isset($application) ? $application->status->value : '') === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-inline">{{ $submitText }}</button>
    <a class="btn btn-secondary" href="{{ route('admin.applications.index') }}">Отмена</a>
</div>
