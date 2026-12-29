@props(['avis', 'afficherOeuvre' => false])

<div {{ $attributes->merge(['class' => 'space-y-4']) }}>
    @forelse ($avis as $a)
        <x-avis-card :avis="$a" :afficher-oeuvre="$afficherOeuvre" />
    @empty
        <p class="text-gray-500">Aucun avis pour le moment.</p>
    @endforelse
</div>
