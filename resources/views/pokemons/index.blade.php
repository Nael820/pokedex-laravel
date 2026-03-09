<x-app-layout>
<x-slot name="header">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <h2 class="font-bold text-3xl text-gray-800 leading-tight flex items-center gap-3">
            <img src="{{ asset('img/pokedex.png') }}" alt="Pokédex" class="h-10 w-10">
            Pokédex
        </h2>
        @auth
        <a href="{{ route('pokemons.create') }}" class="bg-green-50 border-2 border-green-200 text-green-700 hover:bg-green-100 hover:border-green-300 hover:shadow-md px-6 py-2 rounded-lg font-semibold transition whitespace-nowrap">
            + Nouveau Pokémon
        </a>
        @endauth
    </div>
</x-slot>

    <div class="py-12 bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- filtres -->
            <div class="mb-8 bg-white rounded-2xl shadow-xl p-6">
                <form method="GET" action="{{ route('pokemons.index') }}" class="space-y-4">
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <input
                                type="text"
                                name="search"
                                placeholder="Rechercher un Pokémon..."
                                value="{{ request('search') }}"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                            >
                        </div>
                        <div class="w-full md:w-48">
                            <select name="type" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                                <option value="">Tous les types</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    <button 
                        type="submit" 
                        class="px-8 py-3 bg-white border-4 border-black text-black rounded-2xl font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all">
                        Rechercher
                    </button>
                        @if(request('search') || request('type'))
                            <a href="{{ route('pokemons.index') }}" class="px-8 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition text-center">
                                Réinitialiser
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- messages -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <!-- grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse($pokemons as $pokemon)
                    <x-pokemon-card :pokemon="$pokemon" />
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 text-xl">Aucun Pokémon trouvé</p>
                    </div>
                @endforelse
            </div>
<div class="mt-12">
    {{ $pokemons->appends(request()->query())->links() }}
</div>
        </div>
    </div>

    
    @auth
    <div id="addToDeckModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-2xl font-bold mb-4 text-gray-800">Ajouter au Deck</h3>

            <form id="addToDeckForm" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="pokemon_id" id="modalPokemonId">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Choisir un Deck</label>
                    <select name="deck_id" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                        @foreach(auth()->user()->decks()->get() as $deck)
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
<button type="submit" onclick="updateFormAction()" class="flex-1 px-4 py-3 border-2 border-gray-300 rounded-xl font-semibold hover:bg-gray-50 transition">
    Ajouter
</button>
                </div>
            </form>
        </div>
    </div>

    <script>
function openAddToDeckModal(pokemonId) {
    document.getElementById('modalPokemonId').value = pokemonId;
    
    // mise à jour en fonction du deck séléctioné
    updateFormAction();
    document.getElementById('addToDeckModal').classList.remove('hidden');
}

function updateFormAction() {
    const deckSelect = document.querySelector('select[name="deck_id"]');
    if (deckSelect && deckSelect.value) {
        const pokemonId = document.getElementById('modalPokemonId').value;
        document.getElementById('addToDeckForm').action = `/decks/${deckSelect.value}/pokemons`;
    }
}

function closeAddToDeckModal() {
    document.getElementById('addToDeckModal').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    const deckSelect = document.querySelector('select[name="deck_id"]');
    if (deckSelect) {
        deckSelect.addEventListener('change', updateFormAction);
    }
    
    document.getElementById('addToDeckModal').addEventListener('click', function(e) {
        if (e.target === this) closeAddToDeckModal();
    });
});
    </script>
    @endauth

</x-app-layout>