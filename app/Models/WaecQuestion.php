<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaecQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'year',
        'subject',
        'type',
        'question_text',
        'answer',
        'explanation',
        'marks',
        'paper_number',
        'options',
        'correct_option',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function attempts()
    {
        return $this->hasMany(StudentAttempt::class, 'question_id');
    }
}

