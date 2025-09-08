<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'event_date',
        'location',
        'image',

    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function EventRegistrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
    public function registrations()
{
    return $this->hasMany(EventRegistration::class);
}
}
