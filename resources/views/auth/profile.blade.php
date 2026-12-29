<x-layout.app>
    <main class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Mon Profil</h1>
            </div>

            @if (session('status') === 'profile-information-updated')
                <div style="color: green; margin-bottom: 1rem;">
                    Profil mis à jour !
                </div>
            @endif

            <form method="POST" action="{{ route('user-profile-information.update') }}" class="auth-form">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <x-label for="name" :value="__('Nom')" />
                    <x-input id="name" type="text" name="name" :value="old('name', auth()->user()->name)" required />
                    @error('name', 'updateProfileInformation')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <x-label for="email" :value="__('Adresse mail')" />
                    <x-input id="email" type="email" name="email" :value="old('email', auth()->user()->email)" required />
                    @error('email', 'updateProfileInformation')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-primary">{{ __('Enregistrer les modifications') }}</button>
            </form>
        </div>

        <div class="auth-card" style="margin-top: 2rem;">
            <div class="auth-header">
                <h1>Mot de passe</h1>
                <p>Assurez-vous d'utiliser un mot de passe long et sécurisé.</p>
            </div>

            @if (session('status') === 'password-updated')
                <div style="color: green; margin-bottom: 1rem;">
                    Mot de passe modifié avec succès.
                </div>
            @endif

            <form method="POST" action="{{ route('user-password.update') }}" class="auth-form">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <x-label for="current_password" :value="__('Mot de passe actuel')" />
                    <x-input id="current_password" type="password" name="current_password" required autocomplete="current-password" />
                    @error('current_password', 'updatePassword')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <x-label for="password" :value="__('Nouveau mot de passe')" />
                    <x-input id="password" type="password" name="password" required autocomplete="new-password" />
                    @error('password', 'updatePassword')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <x-label for="password_confirmation" :value="__('Confirmer le nouveau mot de passe')" />
                    <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                    @error('password_confirmation', 'updatePassword')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-primary">{{ __('Modifier le mot de passe') }}</button>
            </form>
        </div>
        <div class="auth-card lectures-card-full">
            <x-liste-lectures :lectures="$user->lectures" :oeuvres="$oeuvres" />
        </div>
    </main>
</x-layout.app>
