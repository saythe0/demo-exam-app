@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <section class="home-hero">
        <div class="home-hero__content">
            <span class="home-hero__eyebrow">Бронирование помещений</span>
            <h1>Конференции РФ</h1>
            <p>
                Сервис для оформления заявок на проведение конференций, отслеживания статусов
                и отзывов после завершения мероприятия.
            </p>

            <div class="home-hero__actions">
                @guest
                    <a class="btn btn-inline" href="{{ route('register') }}">Зарегистрироваться</a>
                    <a class="btn btn-secondary" href="{{ route('login') }}">Войти</a>
                @endguest

                @auth
                    <a class="btn btn-inline" href="{{ route('applications.create') }}">Создать заявку</a>
                    <a class="btn btn-secondary" href="{{ route('cabinet') }}">Личный кабинет</a>
                @endauth
            </div>
        </div>

        <div class="home-slider" aria-label="Помещения для конференций">
            <div class="home-slider__track">
                <div class="home-slide home-slide--one">
                    <span>Большой конференц-зал</span>
                </div>
                <div class="home-slide home-slide--two">
                    <span>Переговорная комната</span>
                </div>
                <div class="home-slide home-slide--three">
                    <span>Лекторий</span>
                </div>
                <div class="home-slide home-slide--four">
                    <span>Пространство для форума</span>
                </div>
            </div>

            <button class="home-slider__button home-slider__button--prev" type="button" aria-label="Предыдущий слайд">
                ‹
            </button>
            <button class="home-slider__button home-slider__button--next" type="button" aria-label="Следующий слайд">
                ›
            </button>

            <div class="home-slider__dots" aria-hidden="true">
                <span class="is-active"></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </section>

    <section class="home-summary">
        <article>
            <strong>Заявка онлайн</strong>
            <span>Выберите помещение, дату конференции и способ оплаты.</span>
        </article>
        <article>
            <strong>Статусы</strong>
            <span>Следите за обработкой заявки в личном кабинете.</span>
        </article>
        <article>
            <strong>Отзывы</strong>
            <span>Оставьте отзыв после завершения мероприятия.</span>
        </article>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const slider = document.querySelector('.home-slider');

            if (!slider) {
                return;
            }

            const track = slider.querySelector('.home-slider__track');
            const dots = [...slider.querySelectorAll('.home-slider__dots span')];
            const slidesCount = dots.length;
            let current = 0;
            let timer = null;

            const showSlide = (index) => {
                current = (index + slidesCount) % slidesCount;
                track.style.transform = `translateX(-${current * 100}%)`;

                dots.forEach((dot, dotIndex) => {
                    dot.classList.toggle('is-active', dotIndex === current);
                });
            };

            const start = () => {
                timer = window.setInterval(() => showSlide(current + 1), 3000);
            };

            const restart = () => {
                window.clearInterval(timer);
                start();
            };

            slider.querySelector('.home-slider__button--prev').addEventListener('click', () => {
                showSlide(current - 1);
                restart();
            });

            slider.querySelector('.home-slider__button--next').addEventListener('click', () => {
                showSlide(current + 1);
                restart();
            });

            start();
        })();
    </script>
@endpush
