@extends('layouts.app')

@section('title', 'Создание пользователя')

@section('content')
    <section class="form-page">
        <div class="form-card form-card-wide">
            <h1>Создание пользователя</h1>

            <form method="POST" action="{{ route('admin.users.store') }}">
                @include('admin.users._form', ['submitText' => 'Создать пользователя'])
            </form>
        </div>
    </section>
@endsection
