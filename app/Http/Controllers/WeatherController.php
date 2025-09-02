<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function index(){
        return view("weather");
    }

    public function getWeather(Request $request)
    {
        $city = $request->input('city', 'Manila'); // default Manila
        $apiKey = "7c2f9bfef9f84ff8a4892336250209"; 

        $url = "http://api.weatherapi.com/v1/current.json?key={$apiKey}&q={$city}&aqi=no";

        $response = Http::get($url);

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json([
            'error' => 'City not found or API error'
        ], 404);
    }
}
