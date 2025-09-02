<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Web Quiz 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Your custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/style/app.css') }}">
</head>
<body class="sunny">

<div class="container text-center">
    <h1 class="mb-4">Quiz 1 Weather App</h1>

    <select id="city" class="form-select w-50 mx-auto">
        <option value="Manila">Manila</option>
        <option value="Cebu">Cebu</option>
        <option value="Davao">Davao</option>
        <option value="Baguio">Baguio</option>
        <option value="Tokyo">Tokyo</option>
        <option value="New York">New York</option>
        <option value="London">London</option>
    </select>

    <button class="btn btn-primary mt-3" id="getWeather">Get Weather</button>

    <div id="weather-result">
        <h2 id="location"></h2>
        <h3 id="temp"></h3>
        <div id="weather-icon"></div>
        <p id="condition"></p>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('assets/scripts/script.js') }}"></script>
<script></script>
</body>
</html>
