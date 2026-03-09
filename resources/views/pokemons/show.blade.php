<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-3xl text-gray-800 leading-tight">
                {{ $pokemon->name }} #{{ str_pad($pokemon->pokedex_id, 3, '0', STR_PAD_LEFT) }}
            </h2>
            <a href="{{ route('pokemons.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg font-semibold transition">
                ← Retour au Pokédex
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                
                <!-- image -->
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-12 flex justify-center items-center relative">
                    <img src="{{ $pokemon->image_url }}" alt="{{ $pokemon->name }}" class="w-64 h-64 object-contain drop-shadow-2xl">
                    @if($pokemon->legendary)
                        <span class="absolute top-6 right-6 bg-yellow-400 text-yellow-900 px-4 py-2 rounded-full font-bold text-sm flex items-center gap-2">
                         <img src="{{ asset('img/legendaire.webp') }}" alt="Légendaire" class="h-5 w-5">
                           Légendaire
                        </span>
                    @endif
                </div>

                <div class="p-8">
                    
                    <!-- types -->
                    <div class="mb-6 text-center">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Types</h3>
                        <div class="flex justify-center gap-3">
                            @foreach($pokemon->types as $type)
                                <span class="px-6 py-2 rounded-full text-white font-bold text-lg"
                                    style="background-color: {{ $type->color }}">
                                    {{ $type->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- stats -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                        <div class="bg-red-50 rounded-xl p-4 text-center">
                            <div class="text-3xl font-bold text-red-600">{{ $pokemon->hp }}</div>
                            <div class="text-sm text-gray-600 font-semibold">HP</div>
                        </div>
                        <div class="bg-orange-50 rounded-xl p-4 text-center">
                            <div class="text-3xl font-bold text-orange-600">{{ $pokemon->attack }}</div>
                            <div class="text-sm text-gray-600 font-semibold">Attaque</div>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-4 text-center">
                            <div class="text-3xl font-bold text-blue-600">{{ $pokemon->defense }}</div>
                            <div class="text-sm text-gray-600 font-semibold">Défense</div>
                        </div>
                        <div class="bg-purple-50 rounded-xl p-4 text-center">
                            <div class="text-3xl font-bold text-purple-600">{{ $pokemon->sp_attack }}</div>
                            <div class="text-sm text-gray-600 font-semibold">Att. Spé.</div>
                        </div>
                        <div class="bg-pink-50 rounded-xl p-4 text-center">
                            <div class="text-3xl font-bold text-pink-600">{{ $pokemon->sp_defense }}</div>
                            <div class="text-sm text-gray-600 font-semibold">Déf. Spé.</div>
                        </div>
                        <div class="bg-yellow-50 rounded-xl p-4 text-center">
                            <div class="text-3xl font-bold text-yellow-600">{{ $pokemon->speed }}</div>
                            <div class="text-sm text-gray-600 font-semibold">Vitesse</div>
                        </div>
                    </div>

                    <!-- que ceux qui sont connecté -->
@auth
<div class="flex gap-4">
    @if($decks->isNotEmpty())
        <button onclick="openAddToDeckModal({{ $pokemon->id }})" class="flex-1 bg-white border-2 border-gray-300 text-gray-700 hover:shadow-md py-3 rounded-xl font-bold text-lg transition">
            Ajouter à un deck
        </button>
    @else
        <a href="{{ route('decks.create') }}" class="flex-1 text-center bg-white border-2 border-gray-300 text-gray-700 hover:shadow-md py-3 rounded-xl font-bold text-lg transition">
            Créer un deck d'abord
        </a>
    @endif
    <a href="{{ route('pokemons.edit', $pokemon) }}" class="flex-1 text-center bg-white border-2 border-gray-300 text-gray-700 hover:shadow-md py-3 rounded-xl font-bold text-lg transition">
        Modifier
    </a>
</div>
@endauth
                </div>
            </div>
        </div>
    </div>

    <!-- que ceux qui sont connecté -->
    @auth
    @if($decks->isNotEmpty())
    <div id="addToDeckModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-2xl font-bold mb-4 text-gray-800">Ajouter au Deck</h3>
            
            <form id="addToDeckForm" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="pokemon_id" value="{{ $pokemon->id }}">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Choisir un Deck</label>
                    <select name="deck_id" id="deckSelect" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                        @foreach($decks as $deck)
                            <option value="{{ $deck->id }}">{{ $deck->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantité</label>
                    <input type="number" name="quantity" value="1" min="1" max="99" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeAddToDeckModal()" class="flex-1 px-4 py-3 border-2 border-gray-300 rounded-xl font-semibold hover:bg-gray-50 transition">
                        Annuler
                    </button>
                    <button type="submit" onclick="updateFormActionShow()" class="flex-1 px-4 py-3 border-2 border-gray-300 rounded-xl font-semibold hover:bg-gray-50 transition">
                        Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddToDeckModal() {
            updateFormActionShow();
            document.getElementById('addToDeckModal').classList.remove('hidden');
        }

        function updateFormActionShow() {
            const deckId = document.getElementById('deckSelect').value;
            document.getElementById('addToDeckForm').action = `/decks/${deckId}/pokemons`;
        }

        function closeAddToDeckModal() {
            document.getElementById('addToDeckModal').classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('deckSelect').addEventListener('change', updateFormActionShow);
            document.getElementById('addToDeckModal').addEventListener('click', function(e) {
                if (e.target === this) closeAddToDeckModal();
            });
        });
    </script>
    @endif
    @endauth
</x-app-layout>