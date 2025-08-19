<!DOCTYPE html>
<html>
<head>
    <title>Simple Laravel Navbar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">MySite</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('add') }}">add</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('subtract') }}">subtract</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('multiply') }}">multiply</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('division') }}">division</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container mt-4">
        @yield('content')
    </div>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="{{ URL::asset('assets/scripts/script.js') }}" charset="utf-8"></script>
</body>
</html>