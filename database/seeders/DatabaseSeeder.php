<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Topic;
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
        User::factory(50)->create();
        Topic::create(['name' => 'A collection of featured websites', 'slug' => 'featured']);
        Topic::create(['name' => 'Guides& Turials', 'slug' => 'tutorials']);
        Topic::create(['name' => 'Useful Links', 'slug' => 'links']);
        Post::factory(20)->create();
    }
}
