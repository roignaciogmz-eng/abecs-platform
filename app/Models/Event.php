<?php

namespace App\Models;

use App\Models\EventRegistration;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'date',
        'location',
        'price',
    ];

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
}