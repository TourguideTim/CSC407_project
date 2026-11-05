<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Person;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        
        return view('events.index', compact('events'));
    }

    public function createRegistration($id)
    {
        $person = Person::findOrFail($id);
        $events = Event::all();
        
        return view('events.create', compact('person', 'events'));
    }

    public function storeRegistration(Request $request)
    {
        $request->validate([
            'person_id' => 'required|exists:people,id',
            'event_id' => 'required|exists:events,id'
        ]);

        $person = Person::findOrFail($request->person_id);
        
        // Replaced attach() with syncWithoutDetaching() to prevent duplicate registrations
        $person->events()->syncWithoutDetaching([$request->event_id]);

        return redirect()->route('people.index');
    }
}

/*
AI Source Used: Google Gemini
Prompt Submitted: "so give me the full block DUMBASS"
Information Taken from Results: Streamlined the EventController to strip out elementary comments, maintained the custom createRegistration and storeRegistration routing methods, and upgraded the pivot table relationship assignment to use syncWithoutDetaching() to bulletproof the database against duplicate event registrations.
*/