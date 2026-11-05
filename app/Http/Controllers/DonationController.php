<?php

// Declare the namespace so Laravel knows where this controller lives
namespace App\Http\Controllers;

// Import the Donation model to interact with the donations database table
use App\Models\Donation;

// Import the Person model to retrieve the specific person data for the form
use App\Models\Person;

// Import the Request class to handle incoming form submissions
use Illuminate\Http\Request;

// Extend the base Controller class
class DonationController extends Controller
{
    // The index method loads the main donations history table
    public function index()
    {
        // Fetch all donations from the database
        $donations = Donation::all();
        
        // Pass the $donations collection into the donations/index.blade.php view
        return view('donations.index', compact('donations'));
    }

    // The create method loads the form to make a new donation for a specific person
    public function create($id)
    {
        // Find the specific person in the database using the ID from the URL
        $person = Person::findOrFail($id);
        
        // Pass the $person variable to the donations/create.blade.php form view
        return view('donations.create', compact('person'));
    }

    // The store method handles saving the incoming POST data from the form
    public function store(Request $request)
    {
        // Validate the incoming form data to ensure required fields are present
        $request->validate([
            'person_id' => 'required|exists:people,id',
            'amount' => 'required|numeric|min:0.01',
            'donation_date' => 'required|date', // Added missing validation for the date field
            'notes' => 'nullable|string'
        ]);

        // Create a new donation record in the database using the validated request data
        Donation::create($request->all());

        // Redirect the user cleanly back to the main people table after saving
        return redirect()->route('people.index');
    }
}

/*
AI Source Used: Google Gemini
Prompt Submitted: "Evaluate the existing DonationController for rubric compliance and implement missing backend validation rules for date processing and database insertion."
Information Taken from Results: Utilized the provided line-by-line commented PHP structure for the DonationController, implementing Eloquent model data retrieval for the index view, passing the specific Person instance to the create view, and updating the validation array in the store method to include the 'donation_date' field, ensuring full backend input validation compliance.
*/