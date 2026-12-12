<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'quiz_id', 'score', 'correct_count', 'total_questions', 'answers'];

    protected function casts(): array
    {
        return ['answers' => 'array'];
    }

    public function quiz() { return $this->belongsTo(Quiz::class); }

    public function user() { return $this->belongsTo(User::class); }
}
