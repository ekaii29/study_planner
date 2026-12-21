<?php

namespace Database\Seeders;

use App\Models\StudySession;
use App\Models\StudyTask;
use App\Models\Subject;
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
        $user = User::factory()->create([
            'name' => 'Study Planner Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $subjects = collect([
            Subject::create([
                'user_id' => $user->id,
                'name' => 'Computer Science',
                'code' => 'CS101',
                'instructor' => 'Dr. Ada',
                'color' => '#3b82f6',
                'is_active' => true,
            ]),
            Subject::create([
                'user_id' => $user->id,
                'name' => 'Mathematics',
                'code' => 'MATH201',
                'instructor' => 'Prof. Euler',
                'color' => '#10b981',
                'is_active' => true,
            ]),
        ]);

        $tasks = collect([
            StudyTask::create([
                'subject_id' => $subjects[0]->id,
                'title' => 'Data structures review',
                'description' => 'Review trees, graphs, and complexity.',
                'due_date' => now()->addDays(3),
                'priority' => 'high',
                'status' => 'todo',
                'tags' => ['exam', 'algorithms'],
            ]),
            StudyTask::create([
                'subject_id' => $subjects[0]->id,
                'title' => 'Complete programming assignment',
                'description' => 'Finish the linked-list exercise.',
                'due_date' => now()->addWeek(),
                'priority' => 'medium',
                'status' => 'in_progress',
                'tags' => ['assignment'],
            ]),
            StudyTask::create([
                'subject_id' => $subjects[1]->id,
                'title' => 'Calculus problem set',
                'description' => 'Solve derivative exercises.',
                'due_date' => now()->addDays(5),
                'priority' => 'low',
                'status' => 'todo',
                'tags' => ['practice'],
            ]),
        ]);

        foreach ($tasks as $index => $task) {
            StudySession::create([
                'study_task_id' => $task->id,
                'session_date' => now()->subDays($index)->toDateString(),
                'start_time' => '09:00',
                'duration_minutes' => 30 + ($index * 15),
                'focus_level' => 3 + ($index % 3),
                'notes' => 'Demo study session.',
                'is_completed' => $index < 2,
            ]);
        }

        StudySession::create([
            'study_task_id' => $tasks[0]->id,
            'session_date' => now()->toDateString(),
            'start_time' => '14:00',
            'duration_minutes' => 45,
            'focus_level' => 5,
            'notes' => 'Second demo session.',
            'is_completed' => false,
        ]);
    }
}
