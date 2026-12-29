<header class="main-header">
    <nav class="nav-links">
        <img src="{{ asset('faviconNoback.png') }}" alt="Logo OtakuList" width="80" height="80">

        <h2>OtakuList</h2>

        <div class="nav-links">
            <a href="{{ route('accueil') }}"><i class="fa-solid fa-house"></i> Accueil</a>
            <a href="{{ route('oeuvres.index') }}"> <i class="fa-solid fa-list"></i>Œuvres</a>
            <a href="{{ route('studios.index') }}"><i class="fa-solid fa-clapperboard"></i> Studios</a>            <a href="{{ route('presentation') }}"><i class="fa-solid fa-question"></i> Présentation</a>
            <a href="{{ route('contact') }}"><i class="fa-solid fa-phone"></i> Contact</a>

            @guest
                <a href="{{ route('register') }}"><i class="fa-solid fa-user-pen"></i> S'inscrire</a>
                <a href="{{ route('login') }}"><i class="fa-solid fa-user"></i> Se connecter</a>
            @endguest
            @auth
                <a href="{{ route('profile.edit') }}">{{ Auth::user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit">Déconnexion</button>
                </form>
            @endauth
        </div>
    </nav>
</header>
