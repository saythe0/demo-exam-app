<header class="header">
    <div class="container header__inner">
        <a href="{{ route('cabinet') }}" class="logo">
            Конференции РФ
        </a>

        <nav class="nav">
            @guest
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endguest

            @auth
                <a href="{{ route('cabinet') }}">Личный кабинет</a>
                @if(auth()->user()->role === \App\Enums\UserRoleEnum::Admin)
                    <a href="{{ route('admin.users.index') }}">Админ-панель</a>
                @endif
                <a href="{{ route('applications.index') }}">Мои заявки</a>
                <a href="{{ route('applications.create') }}">Создать заявку</a>

                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            @endauth
        </nav>
    </div>
</header>
