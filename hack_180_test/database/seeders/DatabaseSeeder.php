<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Canzone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Canzone::create([
            'titolo' => "What's on your mind",
            'artista' => 'K Kamp',
            'anno' => 2020
        ]);

        Canzone::create([
            'titolo' => "Forgiveness",
            'artista' => 'K Kamp',
            'anno' => 2021
        ]);

        Canzone::create([
            'titolo' => "Game Ain't Free",
            'artista' => 'K Kamp',
            'anno' => 2021
        ]);

        Canzone::create([
            'titolo' => "Money Baby",
            'artista' => 'K Kamp',
            'anno' => 2013
        ]);
    }
}











     