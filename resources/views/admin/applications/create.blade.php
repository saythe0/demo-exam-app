@extends('layouts.app')

@section('title', 'Создание заявки')

@section('content')
    <section class="form-page">
        <div class="form-card form-card-wide">
            <h1>Создание заявки</h1>

            <form method="POST" action="{{ route('admin.applications.store') }}">
                @include('admin.applications._form', ['submitText' => 'Создать заявку'])
            </form>
        </div>
    </section>
@endsection
