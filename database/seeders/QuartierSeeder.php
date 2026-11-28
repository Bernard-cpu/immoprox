<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Quartier;

class QuartierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $quartiers = [
        'Tokoin', 'Cacavéli', 'Baguida', 'Totsi', 'Amoutivé'
       ];

       foreach ($quartiers as $nom){
        Quartier::firstOrCreate(['nom'=>$nom]);
       }
    }
}
