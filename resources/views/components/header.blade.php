<header class="container">
    <nav class="navbar navbar-expand-md px-3">
        <div class="container-fluid px-0">
            <a class="navbar-brand fw-bold" href="/">Url/Shortener</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    @auth()
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('links.index') }}">Мои ссылки</a>
                        </li>
                    @endauth
                </ul>
            </div>

            @guest()
                <a class="btn btn-warning" href="{{ route('login') }}">Вход</a>
            @endguest

            @auth()
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-danger">Выйти</button>
                </form>
            @endauth
        </div>
    </nav>
</header>
