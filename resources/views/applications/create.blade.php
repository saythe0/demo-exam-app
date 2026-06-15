@extends('layouts.app')

@section('title', 'Создание заявки')

@section('content')
    <section class="form-page">
        <div class="form-card">
            <h1>Создание заявки</h1>

            @if($rooms->isEmpty())
                <div class="alert alert-error">
                    Сейчас нет доступных помещений. Добавьте помещения в базе данных, чтобы создать заявку.
                </div>
            @endif

            <form method="POST" action="{{ route('applications.store') }}">
                @csrf

                <div class="form-group">
                    <label for="room_id">Помещение</label>
                    <select id="room_id" name="room_id" @disabled($rooms->isEmpty())>
                        <option value="">Выберите помещение</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" @selected((int) old('room_id') === $room->id)>
                                {{ $room->title }}
                                @if($room->capacity)
                                    , до {{ $room->capacity }} чел.
                                @endif
                                @if($room->price)
                                    , {{ number_format($room->price, 2, ',', ' ') }} ₽
                                @endif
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
                        value="{{ old('event_date') }}"
                        min="{{ now()->toDateString() }}"
                    >
                    @error('event_date') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="payment_method">Способ оплаты</label>
                    <select id="payment_method" name="payment_method">
                        <option value="">Выберите способ оплаты</option>
                        @foreach($paymentMethods as $paymentMethod)
                            <option value="{{ $paymentMethod->value }}" @selected(old('payment_method') === $paymentMethod->value)>
                                {{ $paymentMethod->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_method') <span class="error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn" @disabled($rooms->isEmpty())>Отправить заявку</button>
            </form>
        </div>
    </section>
@endsection
