
@props(['avis', 'afficherOeuvre' => false])

@php
    $id = $avis->user_id . '-' . $avis->oeuvre_id;
@endphp

<div class="border rounded-lg p-4 bg-white shadow-sm">
    <div class="flex justify-between items-start">
        <div>
            <p class="font-semibold">
                {{ $afficherOeuvre ? $avis->oeuvre->titre : $avis->user->name }}
            </p>
            <p class="text-yellow-500">
                {{ str_repeat('★', $avis->note) }}{{ str_repeat('☆', 5 - $avis->note) }}
            </p>
        </div>
        <span class="text-sm text-gray-500">{{ $avis->created_at->format('d/m/Y') }}</span>
    </div>

    @if ($avis->content)
        <p class="mt-2 text-gray-700">{{ $avis->content }}</p>
    @endif

    @can('update', $avis)
        <div class="mt-3 flex gap-3">
            <button type="button"
                    onclick="document.getElementById('modal-edit-avis-{{ $id }}').showModal()"
                    class="text-blue-600 hover:underline">Modifier</button>
            <button type="button"
                    onclick="document.getElementById('modal-delete-avis-{{ $id }}').showModal()"
                    class="text-red-600 hover:underline">Supprimer</button>
        </div>

        <x-modal name="edit-avis-{{ $id }}">
            <form method="POST" action="{{ route('avis.update', [$avis->oeuvre_id, $avis->user_id]) }}" class="p-6">
                @csrf
                @method('PUT')

                <label class="block font-medium">Note</label>
                <select name="note" class="block w-full mb-3 rounded border-gray-300">
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" @selected($avis->note == $i)>{{ $i }}</option>
                    @endfor
                </select>

                <label class="block font-medium">Commentaire</label>
                <textarea name="content" rows="4" class="block w-full mb-4 rounded border-gray-300">{{ $avis->content }}</textarea>

                <button class="px-4 py-2 bg-blue-600 text-white rounded">Enregistrer</button>
            </form>
        </x-modal>

        <x-modal name="delete-avis-{{ $id }}">
            <form method="POST" action="{{ route('avis.destroy', [$avis->oeuvre_id, $avis->user_id]) }}" class="p-6">
                @csrf
                @method('DELETE')

                <p class="mb-4">Voulez-vous vraiment supprimer cet avis ?</p>
                <button class="px-4 py-2 bg-red-600 text-white rounded">Supprimer</button>
            </form>
        </x-modal>
    @endcan
</div>
