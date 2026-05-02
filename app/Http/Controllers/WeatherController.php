<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function weather()
    {
        $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
            'q' => 'Leyte',
            'appid' => env('WEATHER_API_KEY'),
            'units' => 'metric'
        ]);

        return $response->json();
    }
}