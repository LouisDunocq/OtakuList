<x-layout.guest>
    <main class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Inscription</h1>
                <p>
                    <a href="{{ route('login') }}">Connectez-vous ici</a>
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <x-label for="name" :value="__('Nom')" />
                    <x-input id="name" type="text" name="name" :value="old('name')" required autofocus />
                    @error('name')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <x-label for="email" :value="__('Adresse mail')" />
                    <x-input id="email" type="email" name="email" :value="old('email')" required />
                    @error('email')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <x-label for="password" :value="__('Mot de passe')" />
                    <x-input id="password" type="password" name="password" required autocomplete="new-password" />
                    @error('password')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <x-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
                    <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                <button type="submit" class="btn-primary">S'inscrire</button>
            </form>
        </div>
    </main>
</x-layout.guest>
