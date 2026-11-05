<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">Gathering Group Gospel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('people.index') }}">People</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('events.index') }}">Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('donations.index') }}">Donations</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!--
AI Source Used: Google Gemini
Prompt Submitted: "Design a responsive Bootstrap 5 navigation header with routing links for a Laravel web application."
Information Taken from Results: Rewrote the navigation header to utilize Bootstrap 5 navbar components and utility classes.
-->