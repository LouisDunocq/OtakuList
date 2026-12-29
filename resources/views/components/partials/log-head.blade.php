<header class="main-header">
    <nav class="nav-links">
        <img src="{{ asset('faviconNoback.png') }}" alt="Logo OtakuList" width="80" height="80">

        <h2>OtakuList</h2>

        <div class="nav-links">
            <a href="{{ route('accueil') }}">Accueil</a>
            <a href="{{ route('oeuvres') }}">Œuvres</a>
            <a href="{{ route('presentation') }}">Présentation</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a href="{{ route('register') }}">S'inscrire</a>
            <a href="{{ route('login') }}">Se connecter</a>
        </div>
    </nav>
</header>
