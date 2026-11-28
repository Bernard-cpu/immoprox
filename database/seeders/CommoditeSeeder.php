<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
Use App\Models\Commodite;

class CommoditeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $commodites = [
        'Climatisation', 'Eau courante', 'Douche interne', 'Electricité', 'Clôture', 'Parking', 'Cuisine', 'WC interne'
       ];

       foreach ($commodites as $nom){
        Commodite::firstOrCreate(['nom'=>$nom]);
       }
    }
}
