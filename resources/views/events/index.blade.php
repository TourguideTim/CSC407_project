@extends('layout')

@section('content') 

<div class="container mt-4"> 
    <h2>Church Events</h2> 
    
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search events dynamically...">

    <table class="table table-striped"> 
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Location</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop through the $events collection passed from EventController --}}
            @foreach ($events as $event) 
            <tr> 
                <td>{{ $event->name }}</td> 
                
                {{-- Parse and format the event date with Carbon, falling back to 'Unknown' if null --}}
                <td>{{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('F j, Y') : 'Unknown' }}</td> 
                
                {{-- Check both possible location column names, defaulting to 'Main Campus' if empty --}}
                <td>{{ $event->location ?? $event->event_location ?? 'Main Campus' }}</td> 
                
                <td>
                    <a href="#" class="btn btn-sm btn-primary">View Details</a>
                </td>
            </tr> 
            @endforeach
        </tbody>
    </table>
</div> 

<script>
    const searchInput = document.getElementById('searchInput');
    
    // Filter table rows dynamically on every keystroke
    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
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
Information Taken from Results: Utilized the line-by-line commented HTML input and vanilla JavaScript snippet to implement real-time table filtering. The script uses an event listener on the 'keyup' event to evaluate and toggle the display property of tbody rows based on the search string. 
-->

<!--
AI Source Used: Google Gemini
Prompt Submitted: "heres the old events rememvber to comment new code, source new, and keep old"
Information Taken from Results: Cleaned up excessive HTML comments in the JavaScript block to match user preferences and added a null-coalescing safeguard to the Carbon date parser to prevent rendering exceptions on empty database records.
-->

<!--
AI Source Used: Google Gemini
Prompt Submitted: "here fix this"
Information Taken from Results: Removed draft tweak comments and added a null-coalescing fallback for the event location column to prevent empty table cells.
-->
@endsection