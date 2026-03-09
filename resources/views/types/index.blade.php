<x-app-layout>
<x-slot name="header">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <h2 class="font-bold text-3xl text-gray-800 leading-tight flex items-center gap-3">
            <img src="{{ asset('img/energie.png') }}" alt="Énergie" class="h-10 w-10">
            Gestion des Types
        </h2>
        <a href="{{ route('types.create') }}" class="bg-green-50 border-2 border-green-200 text-green-700 hover:bg-green-100 hover:border-green-300 hover:shadow-md px-6 py-2 rounded-lg font-semibold transition whitespace-nowrap">
            Nouveau Type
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

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Couleur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pokémons</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($types as $type)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-4 py-2 rounded-full text-white font-semibold" style="background-color: {{ $type->color }}">
                                        {{ $type->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $type->color }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $type->pokemons_count }} pokémon(s)
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
    <div class="flex justify-end gap-2">
        <a href="{{ route('types.edit', $type) }}" class="bg-white border-2 border-gray-300 text-gray-700 hover:shadow-md px-3 py-1 rounded-lg transition">
            Modifier
        </a>
        <form method="POST" action="{{ route('types.destroy', $type) }}" onsubmit="return confirm('Supprimer ce type ?')" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-white border-2 border-red-500 text-red-600 hover:shadow-md px-3 py-1 rounded-lg transition">
                Supprimer
            </button>
        </form>
    </div>
</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>