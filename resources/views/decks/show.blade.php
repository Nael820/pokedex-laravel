<x-app-layout>
<x-slot name="header">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <h2 class="font-bold text-3xl text-gray-800 leading-tight flex items-center gap-3">
            <img src="{{ asset('img/deck.jpg') }}" alt="Deck" class="h-10 w-10">
            {{ $deck->name }}
        </h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('decks.edit', $deck) }}" class="bg-white border-2 border-gray-300 text-gray-700 hover:shadow-md px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap">
                Modifier
            </a>
            <a href="{{ route('pokemons.index') }}" class="bg-white border-2 border-gray-300 text-gray-700 hover:shadow-md px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap">
                Ajouter des Pokémons
            </a>
            <a href="{{ route('decks.index') }}" class="bg-white border-2 border-gray-300 text-gray-700 hover:shadow-md px-4 py-2 rounded-lg font-semibold transition whitespace-nowrap">
                Retour
            </a>
        </div>
    </div>
</x-slot>

    <div class="py-12 bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if($deck->description)
                <p class="text-gray-600 mb-6">{{ $deck->description }}</p>
            @endif

            @if($deck->pokemons->isEmpty())
                <div class="text-center py-20">
                    <p class="text-gray-500 text-xl mb-4">Ce deck est vide.</p>
                    <a href="{{ route('pokemons.index') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
                        Parcourir le Pokédex
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($deck->pokemons as $pokemon)
                        <div class="bg-white rounded-2xl shadow-lg p-4 hover:shadow-xl transition">
                            <img src="{{ $pokemon->image_url }}" alt="{{ $pokemon->name }}"
                                class="w-24 h-24 mx-auto object-contain">

                            <h3 class="text-center font-bold text-gray-800 mt-2">{{ $pokemon->name }}</h3>

                            <div class="flex justify-center gap-1 mt-2">
                                @foreach($pokemon->types as $type)
                                    <span class="text-xs px-2 py-1 rounded-full text-white font-semibold"
                                        style="background-color: {{ $type->color }}">
                                        {{ $type->name }}
                                    </span>
                                @endforeach
                            </div>

                            <!-- la quantité -->
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-sm text-gray-600">Quantité :</span>
                                <form method="POST" action="{{ route('decks.pokemons.update', [$deck, $pokemon]) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $pokemon->pivot->quantity }}"
                                        min="1" max="99"
                                        class="w-16 px-2 py-1 border-2 border-gray-200 rounded-lg text-center text-sm">
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded-lg text-sm transition">
                                        ✓
                                    </button>
                                </form>
                            </div>

                            <!-- enlever du deck -->
                            <form method="POST" action="{{ route('decks.pokemons.destroy', [$deck, $pokemon]) }}" class="mt-2" onsubmit="return confirm('Retirer ce Pokémon ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-100 hover:bg-red-200 text-red-600 py-2 rounded-lg text-sm font-semibold transition">
                                    Retirer du deck
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>