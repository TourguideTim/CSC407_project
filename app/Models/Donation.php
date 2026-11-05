<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    // The $fillable array is required for security. 
    // It tells Laravel which database columns are allowed to be populated 
    // when a user submits the "Make a Donation" form.
    protected $fillable = [
        'person_id',
        'amount',
        'donation_date'
    ];

    // The $casts array automatically converts the raw database timestamp 
    // into a PHP Carbon object. This is essential for meeting your project 
    // requirement of displaying "Properly formatted dates" on the frontend.
    protected $casts = [
        'donation_date' => 'datetime',
    ];

    // This method establishes the inverse of a One-to-Many relationship.
    // It allows you to access the person who made the donation by typing $donation->person 
    // in your Controller or Blade template without writing a SQL JOIN.
    public function person()
    {
        return $this->belongsTo(Person::class);
    }
}

//Gemini -> "for Donation.php, What do i need to do code wise to get the correct information on the page? Make sure to comment all information and that all the code that you provide is accutrate and in its simplist form. "