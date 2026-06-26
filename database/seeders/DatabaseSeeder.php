<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Project;
use App\Models\Issue;
use App\Models\Tag;
use App\Models\Comment;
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

        $tags = Tag::factory()->count(8)->create();

        // 2. Create 5 projects
        Project::factory()
            ->count(5)
            ->create()
            ->each(function ($project) use ($tags) {
                // 3. For each project, create 3 to 7 issues
                Issue::factory()
                    ->count(rand(3, 7))
                    ->create(['project_id' => $project->id])
                    ->each(function ($issue) use ($tags) {
                        // 4. Attach 1 to 3 random tags to each issue
                        $issue->tags()->attach(
                            $tags->random(rand(1, 3))->pluck('id')->toArray()
                        );

                        // 5. Add 2 to 5 random comments to each issue
                        Comment::factory()
                            ->count(rand(2, 5))
                            ->create(['issue_id' => $issue->id]);
                    });
            });
    }
}
