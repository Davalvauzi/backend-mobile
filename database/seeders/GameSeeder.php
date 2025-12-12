<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = [
            ['name' => 'Stardew Valley'],
            ['name' => 'Minecraft'],
            ['name' => 'Toram Online'],
        ];

        DB::table('games')->insert($games);
    }
}
