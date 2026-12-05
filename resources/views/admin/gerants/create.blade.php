<x-layout title="Nouveau gérant">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Nouveau gérant</h1>

    <form method="POST" action="{{ route('admin.gerants.store') }}"
          class="bg-white rounded-xl shadow p-6 max-w-xl space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe *</label>
            <input id="password" name="password" type="text" required
                   placeholder="Au moins 8 caractères"
                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            <p class="mt-1 text-xs text-gray-500">Notez-le : vous devrez le communiquer au gérant.</p>
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="chariot_id" class="block text-sm font-medium text-gray-700 mb-1">Chariot assigné *</label>
            <select id="chariot_id" name="chariot_id" required
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                <option value="">— Sélectionner —</option>
                @foreach($chariots as $chariot)
                    <option value="{{ $chariot->id }}" @selected(old('chariot_id') == $chariot->id)>
                        {{ $chariot->nom }} — {{ $chariot->localisation }}
                    </option>
                @endforeach
            </select>
            @error('chariot_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            @if($chariots->isEmpty())
                <p class="mt-1 text-sm text-red-600">Aucun chariot actif. Créez d'abord un chariot.</p>
            @endif
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Créer le gérant
            </button>
            <a href="{{ route('admin.gerants.index') }}"
               class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg">
                Annuler
            </a>
        </div>
    </form>
</x-layout>