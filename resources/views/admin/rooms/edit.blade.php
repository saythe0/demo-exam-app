@extends('layouts.app')

@section('title', 'Редактирование помещения')

@section('content')
    <section class="form-page">
        <div class="form-card form-card-wide">
            <h1>Редактирование помещения</h1>

            <form method="POST" action="{{ route('admin.rooms.update', $room) }}">
                @method('PATCH')
                @include('admin.rooms._form', ['submitText' => 'Сохранить изменения'])
            </form>
        </div>
    </section>
@endsection
