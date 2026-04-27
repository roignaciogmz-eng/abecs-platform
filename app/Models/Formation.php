<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // ✅ IMPORTANT

class Formation extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price'// ✅ AJOUT
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'formations_user')
            ->withPivot('progress', 'started_at', 'completed_at')
            ->withTimestamps();
    }
}