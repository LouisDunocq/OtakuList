<x-layout.app>
    <h1>Liste des œuvres</h1>

    <form method="GET" action="{{ route('oeuvres.index') }}" class="filtre">
        <label for="search">Titre</label>
        <input type="text" id="search" name="search" value="{{ $search }}">
        <button type="submit">Filtrer</button>
    </form>



    <x-oeuvre-grid :oeuvres="$oeuvres" />
</x-layout.app>
