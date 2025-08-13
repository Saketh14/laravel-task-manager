<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Task;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $projectA = Project::create(['name' => 'Website Redesign']);
        $projectB = Project::create(['name' => 'Mobile App Development']);

        Task::create(['name' => 'Design homepage layout', 'priority' => 1, 'project_id' => $projectA->id]);
        Task::create(['name' => 'Fix mobile navigation', 'priority' => 2, 'project_id' => $projectA->id]);
        Task::create(['name' => 'Implement login screen', 'priority' => 1, 'project_id' => $projectB->id]);
        Task::create(['name' => 'Set up API endpoints', 'priority' => 2, 'project_id' => $projectB->id]);
    }
}
