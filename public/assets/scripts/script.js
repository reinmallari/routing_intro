$(document).ready(function() {
    $('#getWeather').on('click', function() {
        let city = $('#city').val();

        $.ajax({
            url: '/weather',
            method: 'GET',
            data: { city: city },
            success: function(data) {
            console.log("Weather API response:", data);

            if (!data.current || !data.current.condition) {
                $("#weather-result").html("<p>Weather data unavailable</p>");
                return;
            }

            // Fill UI
            $('#location').text(`${data.location.name}, ${data.location.country}`);
            $('#temp').text(`${data.current.temp_c}°C`);
            $('#condition').text(data.current.condition.text);
            $('#weather-icon').html(
                `<img src="https:${data.current.condition.icon}" alt="${data.current.condition.text}">`
            );

            // Optional: background class change
            let condition = data.current.condition.text.toLowerCase();
            $('body')
                .removeClass("sunny cloudy rainy snowy")
                .addClass(
                    condition.includes("rain") ? "rainy" :
                    condition.includes("cloud") ? "cloudy" :
                    condition.includes("snow") ? "snowy" :
                    "sunny"
                );
            },
            error: function() {
                alert("City not found or API error.");
            }
        });
    });
});
