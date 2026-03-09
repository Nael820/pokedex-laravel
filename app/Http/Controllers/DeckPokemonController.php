<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use App\Models\Pokemon;
use Illuminate\Http\Request;

class DeckPokemonController extends Controller
{
    public function store(Request $request, Deck $deck)
    {
        abort_if($deck->user_id !== auth()->id(), 403);

        $request->validate([
            'pokemon_id' => 'required|exists:pokemons,id',
            'quantity'   => 'required|integer|min:1|max:99',
        ]);

        $existing = \DB::table('deck_pokemon')
            ->where('deck_id', $deck->id)
            ->where('pokemon_id', $request->pokemon_id)
            ->first();

        if ($existing) {
            \DB::table('deck_pokemon')
                ->where('deck_id', $deck->id)
                ->where('pokemon_id', $request->pokemon_id)
                ->update([
                    'quantity'   => $request->quantity,
                    'updated_at' => now(),
                ]);
        } else {
            \DB::table('deck_pokemon')->insert([
                'deck_id'    => $deck->id,
                'pokemon_id' => $request->pokemon_id,
                'quantity'   => $request->quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Pokémon ajouté au deck !');
    }

    public function update(Request $request, Deck $deck, Pokemon $pokemon)
    {
        abort_if($deck->user_id !== auth()->id(), 403);

        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        \DB::table('deck_pokemon')
            ->where('deck_id', $deck->id)
            ->where('pokemon_id', $pokemon->id)
            ->update([
                'quantity'   => $request->quantity,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Quantité mise à jour !');
    }

    public function destroy(Deck $deck, Pokemon $pokemon)
    {
        abort_if($deck->user_id !== auth()->id(), 403);

        \DB::table('deck_pokemon')
            ->where('deck_id', $deck->id)
            ->where('pokemon_id', $pokemon->id)
            ->delete();

        return back()->with('success', 'Pokémon retiré du deck !');
    }
}