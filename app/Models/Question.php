<?php

namespace App\Models;

use App\Models\Quiz;
use App\Models\Answer;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{

 protected $fillable = [
        'quiz_id',
        'question',
    ];
   public function quiz()
{
    return $this->belongsTo(Quiz::class);
}

public function answers()
{
    return $this->hasMany(Answer::class);
} //
}
