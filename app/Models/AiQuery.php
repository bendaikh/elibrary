<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiQuery extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'query',
        'response',
        'response_time',
        'context_type',
        'context_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor for backwards compatibility with views using 'question'
     */
    public function getQuestionAttribute()
    {
        return $this->query;
    }
}

