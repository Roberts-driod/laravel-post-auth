<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PostStatus;

class PostStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            [
                'name' => 'draft',
                'description' => 'Post is not published yet'
            ],
            [
                'name' => 'published',
                'description' => 'Post is visible to everyone'
            ],
            [
                'name' => 'scheduled',
                'description' => 'Post will be published later'
            ],
            [
                'name' => 'review',
                'description' => 'Post is waiting for review'
            ],
            [
                'name' => 'archived',
                'description' => 'Post is archived'
            ],
            [
                'name' => 'deleted',
                'description' => 'Post is marked as deleted'
            ]
        ];

        foreach ($statuses as $status) {
            PostStatus::create($status);
        }
    }
}