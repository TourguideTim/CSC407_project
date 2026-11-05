@extends('layout')

@section('content')
<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>{{ $person->first_name }} {{ $person->last_name }}'s Profile</h2>
        <a href="{{ route('people.index') }}" class="btn btn-secondary">Back to Directory</a>
    </div>

    <div class="card mb-5 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Member Information</h5>
            <p class="card-text mb-0">
                <strong>Date Joined:</strong> 
                {{ $person->created_at ? $person->created_at->format('F j, Y') : 'Unknown' }}
            </p>
        </div>
    </div>

    <h4 class="mb-3">Event Registration History</h4>
    <table class="table table-striped mb-5">
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Location</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($person->events as $event)
            <tr>
                <td>{{ $event->event_name ?? $event->name }}</td>
                <td>{{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('F j, Y') : 'Unknown' }}</td>
                <td>{{ $event->event_location ?? $event->location }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted">No event registrations on file for this member.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h4 class="mb-3">Donation History</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Amount</th>
                <th>Date</th>
                <th>Notes / Fund</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($person->donations as $donation)
            <tr>
                <td>${{ number_format($donation->amount, 2) }}</td>
                <td>{{ $donation->donation_date ? \Carbon\Carbon::parse($donation->donation_date)->format('F j, Y') : 'Unknown' }}</td>
                <td>{{ $donation->notes }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted">No donations on file for this member.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
</div>

<!-- 
AI Source Used: Google Gemini
Prompt Submitted: "Provide the Blade template code to display a person's event and donation history for the detailed view requirement."
Information Taken from Results: Created the people/show.blade.php template utilizing Bootstrap cards and tables to display a specific person's relational data (events and donations) with properly formatted Carbon dates and forelse fallback logic to satisfy rubric requirements.
-->
@endsection