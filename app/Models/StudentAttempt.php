<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'question_id',
        'response',
        'score',
        'is_correct',
        'attempted_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'attempted_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function question()
    {
        return $this->belongsTo(WaecQuestion::class);
    }
}

