<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="{{ route('home') }}">Student Portal</a>

    <div>
        <a class="btn btn-light btn-sm" href="{{ route('home') }}">Home</a>
        <a class="btn btn-warning btn-sm" href="{{ route('students.index') }}">Students</a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>