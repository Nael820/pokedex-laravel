<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{
    protected $table = 'pokemons';

    protected $fillable = [
        'pokedex_id',
        'name',
        'hp',
        'attack',
        'defense',
        'speed',
        'sp_attack',
        'sp_defense',
        'legendary',
        'image_url',
    ];

    protected $casts = [
        'legendary' => 'boolean',
    ];

    public function types()
    {
        return $this->belongsToMany(Type::class, 'pokemon_type', 'pokemon_id', 'type_id');
    }

    public function decks()
    {
        return $this->belongsToMany(Deck::class, 'deck_pokemon', 'pokemon_id', 'deck_id')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}