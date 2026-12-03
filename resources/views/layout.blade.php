<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bincom Test</title>
    <!-- Use Bootstrap for quick styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .nav-link { margin-right: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <nav class="nav mb-4 bg-light p-2 rounded">
            <a class="nav-link" href="{{ route('question1') }}">Q1: Polling Unit Result</a>
            <a class="nav-link" href="{{ route('question2') }}">Q2: LGA Summed Result</a>
            <a class="nav-link" href="{{ route('question3.create') }}">Q3: Add New Result</a>
        </nav>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
