@extends('layouts.app')

@section('title', 'Редактирование отзыва')

@section('content')
    <section class="form-page">
        <div class="form-card form-card-wide">
            <h1>Редактирование отзыва</h1>

            <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
                @method('PATCH')
                @include('admin.reviews._form', ['submitText' => 'Сохранить изменения'])
            </form>
        </div>
    </section>
@endsection
