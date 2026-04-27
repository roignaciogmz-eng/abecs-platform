<?php

namespace App\Models;

use App\Models\Question;
use App\Models\QuizAttempt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // ✅ IMPORTANT

class Quiz extends Model
{
    protected $fillable = [
        'title',
        'description',
        'slug', // ✅ AJOUT
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * 🔥 Génération automatique du SLUG
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quiz) {
            $quiz->slug = Str::slug($quiz->title);
        });
    }

    // Relations

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}