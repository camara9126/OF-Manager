<x-layout title="Modifier le gérant">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Modifier « {{ $gerant->name }} »</h1>

    <form method="POST" action="{{ route('admin.gerants.update', $gerant) }}"
          class="bg-white rounded-xl shadow p-6 max-w-xl space-y-4">
        @csrf @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
            <input id="name" name="name" type="text" value="{{ old('name', $gerant->name) }}" required
                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
            <input id="email" name="email" type="email" value="{{ old('email', $gerant->email) }}" required
                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="chariot_id" class="block text-sm font-medium text-gray-700 mb-1">Chariot assigné *</label>
            <select id="chariot_id" name="chariot_id" required
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                @foreach($chariots as $chariot)
                    <option value="{{ $chariot->id }}" @selected(old('chariot_id', $gerant->chariot_id) == $chariot->id)>
                        {{ $chariot->nom }} — {{ $chariot->localisation }}
                    </option>
                @endforeach
            </select>
            @error('chariot_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <p class="text-sm text-gray-500">
            Pour changer le mot de passe, utilisez le bouton « Reset MDP » depuis la liste des gérants.
        </p>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Enregistrer
            </button>
            <a href="{{ route('admin.gerants.index') }}"
               class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg">
                Annuler
            </a>
        </div>
    </form>
</x-layout>