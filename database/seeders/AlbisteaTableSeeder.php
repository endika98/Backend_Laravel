<?php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class AlbisteaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fake = Faker::create();
        $categoryIds = DB::table("category")->pluck("id")->toArray();

        if(empty($categoryIds)){  //1
            $this->command->warn("No hay categorias en la tabla category");
            return;
        }

        $albisteas = [];  //2

        for($i = 1 ; $i<=50; $i++){  //3
            $albisteas[] = [
                'izena' => $fake->word, //fake genera automaticamente nomrbes falsos
                'albistea' => $fake->sentence,   
                'data' => $fake->dateTimeThisYear,
                'price' => $fake->randomFloat(2, 10, 500),  //crea precios aleatorios del cien al mila
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table("albistea")->insert($albisteas);

    }
}
