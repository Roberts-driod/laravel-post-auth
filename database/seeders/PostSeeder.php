<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\PostStatus;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $draftStatus = PostStatus::where('name', 'draft')->first();

        Post::create([
            'user_id' => $user->id,
            'status_id' => $draftStatus->id,
            'title' => 'My first post',
            'body' => 'This is my first post content'
        ]);

        Post::create([
            'user_id' => $user->id,
            'status_id' => $draftStatus->id,
            'title' => 'Another post',
            'body' => 'Second example post'
        ]);

        Post::create([
            'user_id' => 2,
            'status_id' => 2,
            'title' => 'Gates',
            'body' => 'Third example post'
        ]);

    }
}
