@extends('layouts.app')

@section('title', 'Создание отзыва')

@section('content')
    <section class="form-page">
        <div class="form-card form-card-wide">
            <h1>Создание отзыва</h1>

            <form method="POST" action="{{ route('admin.reviews.store') }}">
                @include('admin.reviews._form', ['submitText' => 'Создать отзыв'])
            </form>
        </div>
    </section>
@endsection
