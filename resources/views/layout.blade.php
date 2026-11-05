<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChMS Lite - Geneva's Gathering Group Gospel</title>
    
    <!-- Load Bootstrap 5 from CDN for instant styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Load your custom local stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-light">

    <!-- Render the navigation header -->
    @include('header')

    <!-- Main content container -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Bootstrap JS bundle for mobile navbar toggles and interactive components -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!--
AI Source Used: Google Gemini
Prompt Submitted: "Provide Bootstrap 5 layout structures and responsive design integration for a Laravel Church Management System."
Information Taken from Results: Integrated Bootstrap 5 via CDN into the layout skeleton for instant styling and linked a local CSS file.
-->