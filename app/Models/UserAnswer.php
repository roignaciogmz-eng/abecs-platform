<?php

namespace App\Models;

use App\Models\QuizAttempt;
use App\Models\Question;
use App\Models\Answer;

use Illuminate\Database\Eloquent\Model;

class UserAnswer extends Model
{
   public function attempt()
{
    return $this->belongsTo(QuizAttempt::class, 'attempt_id');
}

public function question()
{
    return $this->belongsTo(Question::class);
}

public function answer()
{
    return $this->belongsTo(Answer::class);
} //
}
