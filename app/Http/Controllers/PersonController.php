<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    // The index method handles the main People page
    public function index()
    {
        // Fetch all people from the database, ordered alphabetically by last name
        $people = Person::orderBy('last_name')->get();
        
        // Pass the $people variable into a Blade HTML view named 'people.index'
        return view('people.index', compact('people'));
    }

    // The show method handles the detailed view for a single person
    public function show($id)
    {
        // Find the specific person by their ID, and eager load their related events and donations
        // Using with() prevents the "N+1 query problem", making your application much faster
        $person = Person::with(['events', 'donations'])->findOrFail($id);
        
        // Pass the $person variable into a Blade HTML view named 'people.show'
        return view('people.show', compact('person'));
    }
}
//Source: Gemini AI
//Prompt Used: "For the PersonController, what do I need to do code wise to get the correct information on the page in its simplest form?" Be sure to comment all information. 