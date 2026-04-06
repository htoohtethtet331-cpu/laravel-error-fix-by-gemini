<?php

// namespace Database\Seeders;

// use App\Models\Post;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;

// class PostSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//          Post::factory(10)->create();

//         Post::factory()->create([
//             'title' => 'Test User',
//             'description' => 'test@example.com',
//         ]);
//     }
// }




namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::factory(10)->create();

        Post::factory()->create([
            'title' => 'Test Post',
            'description' => 'This is a test post description.',
        ]);
    }
}