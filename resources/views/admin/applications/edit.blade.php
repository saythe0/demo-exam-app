@extends('layouts.app')

@section('title', 'Редактирование заявки')

@section('content')
    <section class="form-page">
        <div class="form-card form-card-wide">
            <h1>Редактирование заявки</h1>

            <form method="POST" action="{{ route('admin.applications.update', $application) }}">
                @method('PATCH')
                @include('admin.applications._form', ['submitText' => 'Сохранить изменения'])
            </form>
        </div>
    </section>
@endsection
