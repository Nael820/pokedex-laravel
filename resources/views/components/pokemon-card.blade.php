@props(['pokemon'])

<div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group">
    
    <!-- l'image -->
    <div class="relative bg-gradient-to-br from-gray-50 to-gray-100 p-6 flex justify-center">
        <img 
            src="{{ $pokemon->image_url }}" 
            alt="{{ $pokemon->name }}"
            class="w-32 h-32 object-contain group-hover:scale-110 transition-transform duration-300"
        >
        <span class="absolute top-3 left-3 text-xs font-bold text-gray-400">#{{ str_pad($pokemon->pokedex_id, 3, '0', STR_PAD_LEFT) }}</span>
@if($pokemon->legendary)
    <span class="absolute top-3 right-3 text-xs bg-yellow-400 text-yellow-900 px-2 py-1 rounded-full font-bold flex items-center gap-1">
        <img src="{{ asset('img/legendaire.webp') }}" alt="Légendaire" class="h-4 w-4">
        Légendaire
    </span>
@endif
    </div>

    <!-- les infos -->
    <div class="p-4">
        <h3 class="text-lg font-bold text-gray-800 text-center mb-2">{{ $pokemon->name }}</h3>

        <!-- le types -->
        <div class="flex justify-center gap-2 mb-4">
            @foreach($pokemon->types as $type)
                <span class="text-xs px-3 py-1 rounded-full text-white font-semibold"
                    style="background-color: {{ $type->color }}">
                    {{ $type->name }}
                </span>
            @endforeach
        </div>

        <!-- les stats -->
        <div class="grid grid-cols-3 gap-2 text-center text-xs text-gray-600 mb-4">
            <div class="bg-red-50 rounded-lg p-2">
                <div class="font-bold text-red-600">{{ $pokemon->hp }}</div>
                <div>HP</div>
            </div>
            <div class="bg-orange-50 rounded-lg p-2">
                <div class="font-bold text-orange-600">{{ $pokemon->attack }}</div>
                <div>ATK</div>
            </div>
            <div class="bg-blue-50 rounded-lg p-2">
                <div class="font-bold text-blue-600">{{ $pokemon->defense }}</div>
                <div>DEF</div>
            </div>
        </div>

<!-- les boutons -->
<div class="flex gap-2">
    <a href="{{ route('pokemons.show', $pokemon) }}" 
        class="flex-1 text-center bg-white border border-gray-300 text-gray-700 hover:shadow-md py-2 rounded-lg text-sm font-semibold transition">
        Détail
    </a>
    @auth
        <button 
            onclick="openAddToDeckModal({{ $pokemon->id }}, '{{ route('decks.pokemons.store', ['deck' => '__DECK_ID__']) }}')"
            class="flex-1 bg-white border border-gray-300 text-gray-700 hover:shadow-md py-2 rounded-lg text-sm font-semibold transition">
            + Deck
        </button>
        <form method="POST" action="{{ route('pokemons.destroy', $pokemon) }}" onsubmit="return confirm('Supprimer ce Pokémon ?')" class="flex-1">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full bg-white border border-red-500 text-red-600 hover:shadow-md py-2 rounded-lg text-sm font-semibold transition">
             Supprimer
            </button>
        </form>
    @endauth
</div>
    </div>
</div>