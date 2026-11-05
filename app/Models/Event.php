<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'Event_name',
        'Event_Date',
        'Event_Description',
        'Event_person_id'
    ];

    protected $casts = [
        'Event_Date' => 'datetime',
    ];

    public function person()
    {
        return $this->belongsTo(Person::class);
    }
}
//wrote this myself based on the setup in the other pages, We'll see if it works. 