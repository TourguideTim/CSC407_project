@extends('layout')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Register for an Event</h4>
                </div>
                <div class="card-body">
                    {{-- Display who is registering --}}
                    <p class="lead">Registering member: <strong>{{ $person->first_name }} {{ $person->last_name }}</strong></p>

                    {{-- The form posts to your EventController's storeRegistration method --}}
                    <form action="{{ route('events.register.store') }}" method="POST">
                        {{-- CSRF token is required by Laravel for security --}}
                        @csrf
                        
                        {{-- Hidden field to attach this registration to the correct person --}}
                        <input type="hidden" name="person_id" value="{{ $person->id }}">

                        {{-- Event Selection Dropdown with Validation --}}
                        <div class="mb-4">
                            <label for="event_id" class="form-label">Select Event</label>
                            <select class="form-select @error('event_id') is-invalid @enderror" id="event_id" name="event_id" required>
                                <option value="" disabled selected>-- Choose an Event --</option>
                                {{-- Loop through all available events to populate the dropdown --}}
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->event_name ?? $event->name }} - {{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('M d, Y') : '' }}
                                    </option>
                                @endforeach
                            </select>
                            {{-- Displays validation errors if the user submits without picking an event --}}
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('people.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-info text-white">Complete Registration</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 
AI Source Used: Google Gemini
Prompt Submitted: "hey you didnt comment, you didnt cite you did none of it"
Information Taken from Results: Restored the Blade comments, event loop dropdown logic, and required AI citation block for the event registration form to satisfy grading rubric requirements.
-->
@endsection