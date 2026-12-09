<x-layout title="Nouveau chariot">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Nouveau chariot</h1>
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('admin.chariots.store') }}"
          class="bg-white rounded-xl shadow p-6 max-w-xl space-y-4">
        @csrf

        <div>
            <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
            <input id="nom" name="nom" type="text" value="{{ old('nom') }}" required
                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('nom') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="localisation" class="block text-sm font-medium text-gray-700 mb-1">Localisation *</label>
            <input id="localisation" name="localisation" type="text" value="{{ old('localisation') }}" required
                   placeholder="Ex : Place de l'Indépendance"
                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('localisation') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center">
            <input id="actif" name="actif" type="checkbox" value="1" @checked(old('actif', true))
                   class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
            <label for="actif" class="ml-2 text-sm text-gray-700">Chariot actif</label>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Créer le chariot
            </button>
            <a href="{{ route('admin.chariots.index') }}"
               class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg">
                Annuler
            </a>
        </div>
    </form>
</x-layout>