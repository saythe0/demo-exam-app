@extends('layouts.app')

@section('title', 'Редактирование пользователя')

@section('content')
    <section class="form-page">
        <div class="form-card form-card-wide">
            <h1>Редактирование пользователя</h1>

            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @method('PATCH')
                @include('admin.users._form', ['submitText' => 'Сохранить изменения'])
            </form>
        </div>
    </section>
@endsection
