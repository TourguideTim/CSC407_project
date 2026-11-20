@extends('layout')

@section('content')

<div class="container mt-4">
    <h2>Donation History</h2>
    
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search records dynamically...">

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Donor</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop through the $donations collection passed from DonationController --}}
            @foreach ($donations as $donation)
            <tr>
                {{-- Display the donor's full name via the Eloquent person relationship, falling back to 'Unknown' if missing --}}
                <td>{{ $donation->person ? $donation->person->first_name . ' ' . $donation->person->last_name : 'Unknown' }}</td>
                
                <td>${{ number_format($donation->amount, 2) }}</td>
                
                {{-- Parse and format the donation date with Carbon, falling back to 'Unknown' if null --}}
                <td>{{ $donation->donation_date ? \Carbon\Carbon::parse($donation->donation_date)->format('F j, Y') : 'Unknown' }}</td>
                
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
Prompt Submitted: "give me the code to both websites and and site yourself, still following the post instructions i gave you"
Information Taken from Results: Utilized the line-by-line commented HTML table structure with Carbon date formatting and the embedded JavaScript real-time search filtering loop.
-->

<!--
AI Source Used: Google Gemini
Prompt Submitted: "with that what do we do next"
Information Taken from Results: Cleaned up excessive HTML comments in the JavaScript block to match user preferences and added a null-coalescing safeguard to the Carbon date parser to prevent rendering exceptions on empty database records.
-->

<!--
AI Source Used: Google Gemini
Prompt Submitted: "this is the other you needed to fix?"
Information Taken from Results: Replaced the unused Notes / Fund column with the Donor's name via the Eloquent person relationship and removed leftover draft tweak comments.
-->

@endsection