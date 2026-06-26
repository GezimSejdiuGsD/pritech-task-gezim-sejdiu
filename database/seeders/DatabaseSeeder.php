<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Issue;
use App\Models\Tag;
use App\Models\Comment;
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
        // 1. Create a predictable Test User for easy login/testing
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 2. ACTIVATED: Create 10 completely random team users
        $randomUsers = User::factory()->count(10)->create();

        // Merge all users into a single collection for assignments
        $allUsers = collect([$testUser])->merge($randomUsers);

        // 3. Create 8 global tags
        $tags = Tag::factory()->count(8)->create();

        // 4. Create 5 projects
        Project::factory()
            ->count(5)
            ->create([
                // AUTHORIZATION FIX: Dynamically assign a random user as the project owner
                'user_id' => fn() => $allUsers->random()->id 
            ])
            ->each(function ($project) use ($tags, $allUsers) {
                
                // 5. For each project, create 3 to 7 issues
                Issue::factory()
                    ->count(rand(3, 7))
                    ->create(['project_id' => $project->id])
                    ->each(function ($issue) use ($tags, $allUsers) {
                        
                        // 6. Attach 1 to 3 random tags to each issue
                        $issue->tags()->attach(
                            $tags->random(rand(1, 3))->pluck('id')->toArray()
                        );

                        // 7. NEW MANY-TO-MANY ASSIGNMENT: Attach 1 to 4 random members to this issue
                        $issue->users()->attach(
                            $allUsers->random(rand(1, 4))->pluck('id')->toArray()
                        );

                        // 8. Add 2 to 5 random comments to each issue
                        Comment::factory()
                            ->count(rand(2, 5))
                            ->create(['issue_id' => $issue->id]);
                    });
            });
    }
}