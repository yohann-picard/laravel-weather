<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Openweather extends Controller
{
    public function currentWeather(Request $request)
    {
        $location = $request->input('location');

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $location,
            'appid' => config('services.openweather.key'),
            'units' => 'metric',
        ]);

        $json = $response->json();

        return view('openweather', [
            'weatherdata' => $json,
        ]);
    }

    public function forecastWeather(Request $request)
    {
        $location = $request->input('location');

        $response = Http::get('https://api.openweathermap.org/data/2.5/forecast', [
            'q' => $location,
            'appid' => config('services.openweather.key'),
            'units' => 'metric',
        ]);

        $json = $response->json();

        return view('openweather', [
            'weatherdata' => $json,
        ]);
    }

    public function geoWeather(Request $request)
    {
        $lat = $request->input('lat');
        $lon = $request->input('lon');

        $response = Http::get('https://api.openweathermap.org/data/2.5/forecast', [
            'lat' => $lat,
            'lon' => $lon,
            'appid' => config('services.openweather.key'),
            'units' => 'metric',
        ]);

        $json = $response->json();

        return view('openweather', [
            'weatherdata' => $json,
        ]);
    }
}
