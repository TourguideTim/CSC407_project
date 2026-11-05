@extends('layout')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Record a Donation</h4>
                </div>
                <div class="card-body">
                    {{-- Display who the donation is for --}}
                    <p class="lead">Donating on behalf of: <strong>{{ $person->first_name }} {{ $person->last_name }}</strong></p>

                    {{-- The form posts to your DonationController's store method --}}
                    <form action="{{ route('donations.store') }}" method="POST">
                        {{-- CSRF token is required by Laravel for security --}}
                        @csrf
                        
                        {{-- Hidden field to attach this donation to the correct person --}}
                        <input type="hidden" name="person_id" value="{{ $person->id }}">

                        {{-- Amount Input with Validation --}}
                        <div class="mb-3">
                            <label for="amount" class="form-label">Donation Amount ($)</label>
                            <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required>
                            {{-- This block catches and displays the backend validation error message --}}
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Date Input with Validation --}}
                        <div class="mb-3">
                            <label for="donation_date" class="form-label">Date</label>
                            <input type="date" class="form-control @error('donation_date') is-invalid @enderror" id="donation_date" name="donation_date" value="{{ old('donation_date', date('Y-m-d')) }}" required>
                            @error('donation_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Notes Input --}}
                        <div class="mb-4">
                            <label for="notes" class="form-label">Notes / Fund</label>
                            <input type="text" class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" value="{{ old('notes') }}" placeholder="e.g., General Tithe, Building Fund">
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('people.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Save Donation</button>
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
Information Taken from Results: Restored the Blade comments, inline error directives, and required AI citation block for the donation creation form to satisfy grading rubric requirements.
-->
@endsection