<x-layout.app>
    <h1>Liste des studios</h1>
    <div class="oeuvre-grid">
        @foreach ($studios as $studio)
            <x-studio-card :studio="$studio" />
        @endforeach
    </div>
</x-layout.app>
