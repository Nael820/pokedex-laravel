<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pokemon;
use App\Models\Type;

class PokemonSeeder extends Seeder
{
    public function run(): void
    {
        $csvFile = database_path('data/pokemon.csv');
        $file = fopen($csvFile, 'r');
        
        $header = fgetcsv($file);
        
        while (($row = fgetcsv($file)) !== false) {
            $data = array_combine($header, $row);
            
            $pokemon = Pokemon::create([
                'pokedex_id' => (int) $data['pokedex_number'],
                'name'       => $data['name'],
                'hp'         => (int) $data['hp'],
                'attack'     => (int) $data['attack'],
                'defense'    => (int) $data['defense'],
                'speed'      => (int) $data['speed'],
                'sp_attack'  => (int) $data['sp_attack'],
                'sp_defense' => (int) $data['sp_defense'],
                'legendary'  => $data['is_legendary'] === '1',
                // j'ai pris d'autres images que celles fournits car y'en avait avec le fond pas détouré
                'image_url'  => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/' . (int) $data['pokedex_number'] . '.png',
            ]);

            // je recupère les types en prenant pas les doublons
            $typeNames = [];
            if (!empty($data['type1'])) {
                $typeNames[] = ucfirst(trim($data['type1']));
            }
            if (!empty($data['type2']) && trim($data['type2']) !== trim($data['type1'])) {
                $typeNames[] = ucfirst(trim($data['type2']));
            }

            
            $typeNames = array_unique($typeNames);

            $rows = [];
            foreach ($typeNames as $typeName) {
                $type = Type::where('name', $typeName)->first();
                if ($type) {
                    $rows[] = [
                        'pokemon_id' => $pokemon->id,
                        'type_id'    => $type->id,
                    ];
                }
            }

            if (!empty($rows)) {
                \DB::table('pokemon_type')->insert($rows);
            }
        }

        fclose($file);
    }
}