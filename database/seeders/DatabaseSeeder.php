<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PostStatus;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $statuses = [
            'published',
            'draft',
            'scheduled',
            'review',
            'archived',
            'deleted',
        ];

        foreach ($statuses as $statusName) {
            Status::create([
                'name' => $statusName,
            ]);
        }
    }
}
