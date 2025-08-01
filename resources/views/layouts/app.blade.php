<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #A7F3D0, #D1E9FF, #FFFFFF);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        .navbar, footer {
            transition: background-color 0.3s ease;
        }
        .navbar:hover, footer:hover {
            background-color: #4ADE80; /* Green */
        }
        .btn-primary {
            background-color: #3B82F6; /* Blue */
            border-color: #3B82F6;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #2563EB;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light px-4 py-3 shadow">
        <a class="navbar-brand text-2xl font-bold text-blue-600" href="{{ route('articles.index') }}">ART</a>
        <a class="btn btn-outline-info" href="{{ route('articles.create') }}">Tambah Artikel</a>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>

    <footer class="text-center py-4 mt-5 bg-light">
        &copy; {{ date('Y') }} ART. All rights reserved.
    </footer>
</body>
</html>
