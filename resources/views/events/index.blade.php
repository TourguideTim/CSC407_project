{{-- TWEAK 1: Ensure this matches your layout file name. You named it layout.blade.php earlier, so it should be 'layout', not 'layout.app'. --}}
@extends('layout')

{{-- TWEAK 2: Replaced your <body> tags with @section('content') so this injects into your layout's @yield('content') without duplicating the HTML body. --}}
@section('content') 

<div class="container mt-4"> 
    {{-- TWEAK 3: Added a title to satisfy the "Suitable title to the page" rubric requirement. --}}
    <h2>Church Events</h2> 
    
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search events dynamically...">

    {{-- TWEAK 4: Converted the <div> loop into a table for a "Suitable display of the events" that matches your People page. --}}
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
            @foreach ($events as $event) 
            <tr> 
                {{-- TWEAK 5: Changed to standard Laravel snake_case column names (adjust if your database strictly uses caps). --}}
                <td>{{ $event->event_name }}</td> 
                
                {{-- TWEAK 6: Added Carbon parsing to satisfy the "Properly formatted dates" rubric requirement. --}}
                {{-- TWEAK 9 [NEW]: Added a fallback ternary operator (? : 'Unknown') to prevent 500 errors if a database record is missing a date. --}}
                <td>{{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('F j, Y') : 'Unknown' }}</td> 
                
                <td>{{ $event->event_location }}</td> 
                
                <td>
                    {{-- TWEAK 7: Changed your '//' text to a valid Blade comment and added a placeholder View button. --}}
                    {{-- The rest of details will be when you click the event and go to their page. --}}
                    <a href="#" class="btn btn-sm btn-primary">View Details</a>
                </td>
            </tr> 
            @endforeach
        </tbody>
    </table>
</div> 

<script>
    // TWEAK 10 [NEW]: Removed elementary HTML comments from the JS block as previously requested, replacing them with clean logic comments.
    const searchInput = document.getElementById('searchInput');
    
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

{{-- TWEAK 8: Replaced the trailing </div> and </body> tags with the closing section directive. --}}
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
@endsection