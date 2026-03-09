<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deck extends Model
{
    protected $table = 'decks';
    
    protected $fillable = ['name', 'description', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pokemons()
    {
        return $this->belongsToMany(Pokemon::class, 'deck_pokemon', 'deck_id', 'pokemon_id')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}