<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email'=>'admin@immoproximite.tg'],
            [
                'nom'=>'Admin',
                'prenom'=>'Principal',
                'tel'=>'+22890000000',
                'role'=>'admin',
                'password'=>env('ADMIN_PASSWORD', 'ChangeMoi123',)
            ]
        );
    }
}
