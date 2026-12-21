<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyTask extends Model
{
    protected $fillable = [
        'subject_id',
        'title',
        'description',
        'due_date',
        'priority',
        'status',
        'tags',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'tags' => 'array',
        ];
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function studySessions(): HasMany
    {
        return $this->hasMany(StudySession::class);
    }
}
