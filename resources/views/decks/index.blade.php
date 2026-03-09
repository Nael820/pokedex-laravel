<x-app-layout>
<x-slot name="header">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <h2 class="font-bold text-3xl text-gray-800 leading-tight flex items-center gap-3">
            <img src="{{ asset('img/deck.jpg') }}" alt="Deck" class="h-10 w-10">
            Mes Decks
        </h2>
        <a href="{{ route('decks.create') }}" class="bg-green-50 border-2 border-green-200 text-green-700 hover:bg-green-100 hover:border-green-300 hover:shadow-md px-6 py-2 rounded-lg font-semibold transition whitespace-nowrap">
            Nouveau Deck
        </a>
    </div>
</x-slot>

    <div class="py-12 bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if($decks->isEmpty())
                <div class="text-center py-20">
                    <p class="text-gray-500 text-xl mb-4">Vous n'avez aucun deck pour l'instant.</p>
                    <a href="{{ route('decks.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
                        Créer mon premier deck
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($decks as $deck)
                        <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-xl font-bold text-gray-800">{{ $deck->name }}</h3>
                                <span class="bg-indigo-100 text-indigo-700 text-sm px-3 py-1 rounded-full font-semibold">
                                    {{ $deck->pokemons_count }} Pokémon(s)
                                </span>
                            </div>

                            @if($deck->description)
                                <p class="text-gray-500 text-sm mb-4">{{ $deck->description }}</p>
                            @endif

<div class="flex gap-2 mt-4">
    <a href="{{ route('decks.show', $deck) }}" class="flex-1 text-center bg-white border border-gray-300 text-gray-700 hover:shadow-md py-2 rounded-lg font-semibold transition">
        Voir
    </a>
    <a href="{{ route('decks.edit', $deck) }}" class="flex-1 text-center bg-white border border-gray-300 text-gray-700 hover:shadow-md py-2 rounded-lg font-semibold transition">
        Modifier
    </a>
    <form method="POST" action="{{ route('decks.destroy', $deck) }}" onsubmit="return confirm('Supprimer ce deck ?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-white border border-red-500 text-red-600 hover:shadow-md px-4 py-2 rounded-lg font-semibold transition">
            Supprimer
        </button>
    </form>
</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>