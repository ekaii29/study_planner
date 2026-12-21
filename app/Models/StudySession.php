<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudySession extends Model
{
    protected $fillable = [
        'study_task_id',
        'session_date',
        'start_time',
        'duration_minutes',
        'focus_level',
        'notes',
        'is_completed',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'is_completed' => 'boolean',
        ];
    }

    public function studyTask(): BelongsTo
    {
        return $this->belongsTo(StudyTask::class);
    }
}
