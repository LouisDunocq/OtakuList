
@props(['oeuvres'])

<div class="oeuvre-grid">
    @foreach ($oeuvres as $oeuvre)
        <x-oeuvre-card :oeuvre="$oeuvre" />
    @endforeach
</div>
