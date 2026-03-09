<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 leading-tight">
            Créer un Pokémon
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <form method="POST" action="{{ route('pokemons.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- numéro pokédex -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Numéro Pokédex *</label>
                            <input type="number" name="pokedex_id" value="{{ old('pokedex_id') }}" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                                placeholder="Ex: 151">
                            @error('pokedex_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- nom -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                                placeholder="Ex: Mew">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- les stats -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">HP *</label>
                            <input type="number" name="hp" value="{{ old('hp') }}" required min="1"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                            @error('hp')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Attaque *</label>
                            <input type="number" name="attack" value="{{ old('attack') }}" required min="1"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                            @error('attack')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Défense *</label>
                            <input type="number" name="defense" value="{{ old('defense') }}" required min="1"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                            @error('defense')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Att. Spé. *</label>
                            <input type="number" name="sp_attack" value="{{ old('sp_attack') }}" required min="1"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                            @error('sp_attack')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Déf. Spé. *</label>
                            <input type="number" name="sp_defense" value="{{ old('sp_defense') }}" required min="1"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                            @error('sp_defense')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vitesse *</label>
                            <input type="number" name="speed" value="{{ old('speed') }}" required min="1"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                            @error('speed')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- types -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Types * (1 ou 2)</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @foreach($types as $type)
                                <label class="flex items-center gap-2 p-3 border-2 border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer">
                                    <input type="checkbox" name="types[]" value="{{ $type->id }}" 
                                        {{ in_array($type->id, old('types', [])) ? 'checked' : '' }}
                                        class="rounded">
                                    <span class="text-xs px-2 py-1 rounded-full text-white font-semibold" style="background-color: {{ $type->color }}">
                                        {{ $type->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('types')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- URL image -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">URL de l'image</label>
                        <input type="url" name="image_url" value="{{ old('image_url') }}"
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                            placeholder="https://example.com/pokemon.png">
                        @error('image_url')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                <!-- légendaire -->
                <div class="flex items-center gap-3">
                        <input type="checkbox" name="legendary" value="1" {{ old('legendary') ? 'checked' : '' }}
                                class="w-5 h-5 text-indigo-600 border-gray-300 rounded">
                    <label class="text-sm font-medium text-gray-700 bg-yellow-50 border-2 border-yellow-400 rounded-xl px-4 py-2 flex items-center gap-2">
                              Pokémon légendaire 
                          <img src="{{ asset('img/legendaire.webp') }}" alt="Légendaire" class="h-5 w-5">
                    </label>
                </div>

                    <!-- boutons -->
                    <div class="flex gap-4 pt-4">
                        <a href="{{ route('pokemons.index') }}" class="flex-1 text-center px-6 py-3 border-2 border-gray-300 rounded-xl font-semibold hover:bg-gray-50 transition">
                            Annuler
                        </a>
                        <button type="submit" class="flex-1 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold shadow-lg transition">
                            Créer le Pokémon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>