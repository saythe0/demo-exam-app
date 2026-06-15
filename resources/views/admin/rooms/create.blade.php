@extends('layouts.app')

@section('title', 'Создание помещения')

@section('content')
    <section class="form-page">
        <div class="form-card form-card-wide">
            <h1>Создание помещения</h1>

            <form method="POST" action="{{ route('admin.rooms.store') }}">
                @include('admin.rooms._form', ['submitText' => 'Создать помещение'])
            </form>
        </div>
    </section>
@endsection
