<x-layout.guest>
    <main class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Connexion</h1>
                <p>
                    Pas encore inscrit ?
                    <a href="{{ route('register') }}">Inscrivez-vous ici</a>
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <x-label for="email" :value="__('Adresse mail')"/>
                    <x-input id="email" type="email" name="email" :value="old('email')" required/>
                </div>

                <div class="form-group">
                    <div class="form-row">
                        <x-label for="password" :value="__('Mot de passe')"/>
                        <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                    </div>
                    <x-input id="password" type="password" name="password" required/>
                </div>

                <div class="form-check">
                    <x-input id="remember" name="remember" type="checkbox"/>
                    <x-label for="remember">Rester connecté</x-label>
                </div>

                <button type="submit" class="btn-primary">{{ __('Se connecter') }}</button>
            </form>
        </div>
    </main>
</x-layout.guest>
