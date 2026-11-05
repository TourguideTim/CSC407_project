<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Gemini -> "where do we go after this?" 
class Person extends Model
{
    // Allows the application to save new people via forms
    protected $fillable = ['first_name', 'last_name', 'email', 'phone'];

    // Establishes a One-to-Many relationship (one person can make multiple donations)
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    // Establishes a Many-to-Many relationship (a person can attend multiple events)
    // Laravel automatically looks for the 'event_person' pivot table you migrated
    public function events()
    {
        return $this->belongsToMany(Event::class);
    }
}
//Gemini -> "where do we go after this?" 