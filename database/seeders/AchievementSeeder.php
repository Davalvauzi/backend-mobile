<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Achievement;
use App\Models\Game;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gamesData = [
            'Stardew Valley' => [
                ['name' => 'Greenhorn', 'description' => 'Earn 15,000g'],
                ['name' => 'Cowpoke', 'description' => 'Earn 50,000g'],
                ['name' => 'Homesteader', 'description' => 'Earn 250,000g'],
                ['name' => 'Millionaire', 'description' => 'Earn 1,000,000g'],
                ['name' => 'Legend', 'description' => 'Earn 10,000,000g'],
            ],
            'Minecraft' => [
                ['name' => 'Taking Inventory', 'description' => 'Open your inventory.'],
                ['name' => 'Getting Wood', 'description' => 'Attack a tree until a block of wood pops out.'],
                ['name' => 'Benchmarking', 'description' => 'Craft a workbench with four blocks of wooden planks.'],
                ['name' => 'Time to Strike!', 'description' => 'Use planks and sticks to make a sword.'],
                ['name' => 'Monster Hunter', 'description' => 'Attack and destroy a monster.'],
            ],
            'Toram Online' => [
                ['name' => 'Story Mission: Chapter 1', 'description' => 'Clear Chapter 1 of the main story.'],
                ['name' => 'Level 50', 'description' => 'Reach Level 50.'],
                ['name' => 'First Friend', 'description' => 'Add a friend to your list.'],
                ['name' => 'Skill Point', 'description' => 'Acquire a skill point.'],
                ['name' => 'Boss Defeated', 'description' => 'Defeat a boss monster.'],
            ],
        ];

        foreach ($gamesData as $gameName => $achievements) {
            $game = Game::where('name', $gameName)->first();

            if ($game) {
                foreach ($achievements as $achievement) {
                    Achievement::create([
                        'game_id' => $game->id,
                        'title' => $achievement['name'],
                        'description' => $achievement['description'],
                    ]);
                }
            }
        }
    }
}
