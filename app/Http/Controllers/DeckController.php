<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use Illuminate\Http\Request;

class DeckController extends Controller
{
    public function index()
    {
        $decks = auth()->user()->decks()->withCount('pokemons')->get();
        return view('decks.index', compact('decks'));
    }

    public function create()
    {
        return view('decks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        Deck::create($validated);

        return redirect()->route('decks.index')->with('success', 'Deck créé !');
    }

    public function show(Deck $deck)
    {
        abort_if($deck->user_id !== auth()->id(), 403);
        $deck->load('pokemons.types');
        return view('decks.show', compact('deck'));
    }

    public function edit(Deck $deck)
    {
        abort_if($deck->user_id !== auth()->id(), 403);
        return view('decks.edit', compact('deck'));
    }

    public function update(Request $request, Deck $deck)
    {
        abort_if($deck->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $deck->update($validated);

        return redirect()->route('decks.show', $deck)->with('success', 'Deck modifié !');
    }

    public function destroy(Deck $deck)
    {
        abort_if($deck->user_id !== auth()->id(), 403);
        $deck->delete();
        return redirect()->route('decks.index')->with('success', 'Deck supprimé !');
    }
}