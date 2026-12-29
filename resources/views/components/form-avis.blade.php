@props(['oeuvre'])

@auth
    <button type="button"
            onclick="document.getElementById('modal-create-avis').showModal()"
            class="px-4 py-2 bg-blue-600 text-white rounded">Donner mon avis</button>

    <x-modal name="create-avis" :show="$errors->isNotEmpty()">
        <form method="POST" action="{{ route('avis.store', $oeuvre) }}" class="p-6">
            @csrf

            <label class="block font-medium">Note</label>
            <select name="note" class="block w-full mb-1 rounded border-gray-300">
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected(old('note') == $i)>{{ $i }}</option>
                @endfor
            </select>
            @error('note')
            <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
            @enderror

            <label class="block font-medium mt-3">Commentaire</label>
            <textarea name="content" rows="4" class="block w-full mb-4 rounded border-gray-300">{{ old('content') }}</textarea>
            @error('content')
            <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
            @enderror

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Publier</button>
        </form>
    </x-modal>
@endauth
