@extends('layout')

@section('content')

<div class="container mt-4">
    <h2>People Directory</h2>
    
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search records dynamically...">

    <table class="table table-striped">
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Date Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop through the $people collection passed from PersonController --}}
            @foreach ($people as $person)
            <tr>
                <td>{{ $person->first_name }}</td>
                <td>{{ $person->last_name }}</td>
                
                {{-- Use Carbon to format the created_at timestamp into a readable Month Day, Year format --}}
                <td>{{ $person->created_at ? $person->created_at->format('F j, Y') : 'Unknown' }}</td>
                
                <td>
                    {{-- Route to the person's detailed profile view --}}
                    <a href="{{ route('people.show', $person->id) }}" class="btn btn-sm btn-primary">View</a>
                    
                    {{-- Route to the donation creation form for this specific person --}}
                    <a href="{{ route('donations.create', $person->id) }}" class="btn btn-sm btn-success">Donate</a>
                    
                    {{-- Route to the event registration form for this specific person --}}
                    <a href="{{ route('events.register.create', $person->id) }}" class="btn btn-sm btn-info">Register</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    // Get the search input element to listen for keystrokes
    const searchInput = document.getElementById('searchInput');
    
    // Trigger filtering logic on every keyup event
    searchInput.addEventListener('keyup', function() {
        
        // Convert input to lowercase for case-insensitive matching
        const filter = searchInput.value.toLowerCase();
        
        // Select all table rows inside the tbody
        const rows = document.querySelectorAll('tbody tr');
        
        // Evaluate each row against the search string
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            
            // Toggle display property based on whether the string matches
            if (text.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<!-- 
AI Source Used: Google Gemini
Prompt Submitted: "lets handle the search functionality, assume the rule i have repeatly set"
Information Taken from Results: Utilized the line-by-line commented HTML input and vanilla JavaScript snippet to implement real-time table filtering.
-->

<!-- 
AI Source Used: Google Gemini
Prompt Submitted: "check this and also like u dont need to comment the html tags, ik what those do"
Information Taken from Results: Cleaned up the file to remove elementary HTML comments while preserving Blade, route, and logic documentation, and confirmed the malformed foreach bug is located in the layout files.
-->

<!-- 
AI Source Used: Google Gemini
Prompt Submitted: "Provide the Blade HTML and PHP logic to implement properly formatted dates in a Laravel table for a ChMS project."
Information Taken from Results: Added a 'Date Joined' column to the People table and utilized Laravel's Carbon instance via the format('F j, Y') method to display the database timestamps as readable dates to fulfill project rubric requirements.
-->
@endsection