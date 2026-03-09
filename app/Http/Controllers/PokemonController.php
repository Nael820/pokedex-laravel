<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use App\Models\Type;
use App\Models\Deck;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    public function index(Request $request)
    {
        $types = Type::all();
        $query = Pokemon::with('types');

        if ($request->filled('type')) {
            $query->whereHas('types', function ($q) use ($request) {
                $q->where('types.id', $request->type);
            });
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $pokemons = $query->orderBy('pokedex_id')->paginate(20);

        return view('pokemons.index', compact('pokemons', 'types'));
    }

    public function show(Pokemon $pokemon)
    {
        $pokemon->load('types');
        $decks = auth()->check() ? auth()->user()->decks : collect();
        return view('pokemons.show', compact('pokemon', 'decks'));
    }

    public function create()
    {
        $types = Type::all();
        return view('pokemons.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pokedex_id' => 'required|integer|unique:pokemons',
            'name'       => 'required|string|max:255',
            'hp'         => 'required|integer',
            'attack'     => 'required|integer',
            'defense'    => 'required|integer',
            'speed'      => 'required|integer',
            'sp_attack'  => 'required|integer',
            'sp_defense' => 'required|integer',
            'legendary'  => 'boolean',
            'image_url'  => 'nullable|url',
            'types'      => 'required|array',
        ]);

        $pokemon = Pokemon::create($validated);
        $pokemon->types()->sync($request->types);

        return redirect()->route('pokemons.index')->with('success', 'Pokémon créé !');
    }

    public function edit(Pokemon $pokemon)
    {
        $types = Type::all();
        return view('pokemons.edit', compact('pokemon', 'types'));
    }

    public function update(Request $request, Pokemon $pokemon)
    {
        $validated = $request->validate([
            'pokedex_id' => 'required|integer|unique:pokemons,pokedex_id,' . $pokemon->id,
            'name'       => 'required|string|max:255',
            'hp'         => 'required|integer',
            'attack'     => 'required|integer',
            'defense'    => 'required|integer',
            'speed'      => 'required|integer',
            'sp_attack'  => 'required|integer',
            'sp_defense' => 'required|integer',
            'legendary'  => 'boolean',
            'image_url'  => 'nullable|url',
            'types'      => 'required|array',
        ]);

        $pokemon->update($validated);
        $pokemon->types()->sync($request->types);

        return redirect()->route('pokemons.index')->with('success', 'Pokémon modifié !');
    }

    public function destroy(Pokemon $pokemon)
    {
        $pokemon->delete();
        return redirect()->route('pokemons.index')->with('success', 'Pokémon supprimé !');
    }
}