@extends('layouts.app')

@section('title', 'Мои заявки')

@section('content')
    <section class="applications-page">
        <div class="page-heading">
            <h1>Мои заявки</h1>
            <a class="btn btn-inline" href="{{ route('applications.create') }}">Создать заявку</a>
        </div>

        @if($applications->isEmpty())
            <div class="card">
                <p>У вас пока нет заявок.</p>
            </div>
        @else
            <div class="application-list">
                @foreach($applications as $application)
                    <article class="application-card">
                        <div class="application-card__header">
                            <h2>Заявка №{{ $application->id }}</h2>
                            <span class="status">{{ $application->status->label() }}</span>
                        </div>

                        <dl class="application-card__data">
                            <div>
                                <dt>Помещение</dt>
                                <dd>{{ $application->room?->title ?? 'Не указано' }}</dd>
                            </div>
                            <div>
                                <dt>Дата конференции</dt>
                                <dd>{{ $application->event_date->format('d.m.Y') }}</dd>
                            </div>
                            <div>
                                <dt>Способ оплаты</dt>
                                <dd>{{ $application->payment_method->label() }}</dd>
                            </div>
                            <div>
                                <dt>Дата создания</dt>
                                <dd>{{ $application->created_at->format('d.m.Y H:i') }}</dd>
                            </div>
                        </dl>

                        @if($application->review)
                            <div class="review-box">
                                <strong>Ваш отзыв:</strong>
                                <span>{{ $application->review->rating }}/5</span>
                                <p>{{ $application->review->text }}</p>
                            </div>
                        @elseif($application->status === \App\Enums\ApplicationStatusEnum::COMPLETED)
                            <a class="btn btn-inline" href="{{ route('applications.review', $application) }}">Оставить отзыв</a>
                        @endif
                    </article>
                @endforeach
            </div>

            {{ $applications->links() }}
        @endif
    </section>
@endsection
