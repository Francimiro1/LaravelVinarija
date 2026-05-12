<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Podrum;
use App\Models\Vino;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kreiraj 5 podruma
        Podrum::factory(5)->create()->each(function ($podrum) {

            // Za svaki podrum kreiraj 3 vina
            Vino::factory(3)->create([
                'podrum_id' => $podrum->id
            ]);

        });
    }
}
?>