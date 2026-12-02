<?php

namespace Database\Seeders;

use App\Models\ForumCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = [
            ['name' => 'FC Football', 'slug' => 'fc-football'],
            ['name' => 'FC Movies', 'slug' => 'fc-movies'],
            ['name' => 'FC News', 'slug' => 'fc-news'],
            ['name' => 'FC VideoGames', 'slug' => 'fc-videogames'],
            ['name' => 'Weekly Forum', 'slug' => 'weekly-forum'],
            ['name' => 'Weekly Forum with Native Speaker', 'slug' => 'weekly-native'],
        ];

        foreach ($categories as $category) {
            ForumCategory::firstOrCreate(['slug' => $category['slug']], $category);
        }

        $this->call(RoleSeeder::class);
        $this->call(AdminSeeder::class);
    }
}
