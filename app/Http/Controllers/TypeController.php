<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::withCount('pokemons')->get();
        return view('types.index', compact('types'));
    }

    public function create()
    {
        return view('types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255|unique:types',
            'color' => 'required|string|max:7',
        ]);

        Type::create($validated);

        return redirect()->route('types.index')->with('success', 'Type créé !');
    }

    public function edit(Type $type)
    {
        return view('types.edit', compact('type'));
    }

    public function update(Request $request, Type $type)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255|unique:types,name,' . $type->id,
            'color' => 'required|string|max:7',
        ]);

        $type->update($validated);

        return redirect()->route('types.index')->with('success', 'Type modifié !');
    }

    public function destroy(Type $type)
    {
        $type->delete();
        return redirect()->route('types.index')->with('success', 'Type supprimé !');
    }
}