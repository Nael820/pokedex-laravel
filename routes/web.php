<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\DeckController;
use App\Http\Controllers\DeckPokemonController;
use Illuminate\Support\Facades\Route;


Route::get('/', [PokemonController::class, 'index'])->name('home');


Route::get('/pokemons', [PokemonController::class, 'index'])->name('pokemons.index');


Route::middleware('auth')->group(function () {

    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    Route::get('/pokemons/create', [PokemonController::class, 'create'])->name('pokemons.create');
    Route::post('/pokemons', [PokemonController::class, 'store'])->name('pokemons.store');
    Route::get('/pokemons/{pokemon}/edit', [PokemonController::class, 'edit'])->name('pokemons.edit');
    Route::put('/pokemons/{pokemon}', [PokemonController::class, 'update'])->name('pokemons.update');
    Route::delete('/pokemons/{pokemon}', [PokemonController::class, 'destroy'])->name('pokemons.destroy');

    
    Route::resource('types', TypeController::class);

    
    Route::resource('decks', DeckController::class);

    
    Route::post('/decks/{deck}/pokemons', [DeckPokemonController::class, 'store'])->name('decks.pokemons.store');
    Route::patch('/decks/{deck}/pokemons/{pokemon}', [DeckPokemonController::class, 'update'])->name('decks.pokemons.update');
    Route::delete('/decks/{deck}/pokemons/{pokemon}', [DeckPokemonController::class, 'destroy'])->name('decks.pokemons.destroy');

});


Route::get('/pokemons/{pokemon}', [PokemonController::class, 'show'])->name('pokemons.show');

require __DIR__.'/auth.php';