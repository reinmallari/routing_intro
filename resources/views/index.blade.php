<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audio Quiz Activity</title>
    <link rel="stylesheet" href="{{ asset('assets/style/style.css') }}">
</head>
<body>


  <div class="container-wrapper">

    <div class="navbar">
      <h2>Audio Quiz Activity</h2>
    </div>

    <div class="form-container">
      <div class="field-wrapper">
        <label for="audioSelect">Choose an Audio:</label>
        <select id="audioSelect">
            <option value="">Select Audio:</option>
            <option value="1">Audio 1</option>
            <option value="2">Audio 2</option>
        </select>
      </div>
      <div class="field-wrapper">
        <audio id="audio" controls>
            <source id="audioSource" src="" type="audio/mpeg">
            Your browser does not support the audio element.
        </audio>
      </div>
    </div>

    <div class="footer-wrapper">

    </div>
  </div>


  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="{{ URL::asset('assets/scripts/script.js') }}" charset="utf-8"></script>
</body>
</html>
