@props(['name', 'show' => false])

<dialog id="modal-{{ $name }}"
        onclick="if (event.target === this) this.close()"
    {{ $attributes->merge(['class' => 'rounded-lg shadow-xl p-0 w-full max-w-lg backdrop:bg-black/50']) }}>

    <div class="flex justify-end px-4 pt-3">
        <button type="button" onclick="this.closest('dialog').close()"
                aria-label="Fermer" class="text-gray-500 hover:text-gray-800 text-2xl leading-none">&times;</button>
    </div>

    {{ $slot }}
</dialog>

@if ($show)
    <script>document.getElementById('modal-{{ $name }}').showModal();</script>
@endif
