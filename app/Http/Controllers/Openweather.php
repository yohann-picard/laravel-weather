<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class Openweather extends Controller
{
    public function currentWeather(Request $request): View
    {
        $location = $request->string('location')->toString();

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $location,
            'appid' => config('services.openweather.key'),
            'units' => 'metric',
        ]);

        return view('openweather', [
            'currentWeatherData' => $response->json(),
        ]);
    }

    public function forecastWeather(Request $request): View
    {
        $location = $request->string('location')->toString();

        $response = Http::get('https://api.openweathermap.org/data/2.5/forecast', [
            'q' => $location,
            'appid' => config('services.openweather.key'),
            'units' => 'metric',
        ]);

        return view('openweather', [
            'forecastWeatherData' => $response->json(),
        ]);
    }

    public function bothWeather(Request $request): View
    {
        $validated = $request->validate([
            'location' => ['required', 'string', 'max:255'],
        ]);

        $location = $validated['location'];

        $parameters = [
            'q' => $location,
            'appid' => config('services.openweather.key'),
            'units' => 'metric',
        ];

        $currentWeatherResponse = Http::get(
            'https://api.openweathermap.org/data/2.5/weather',
            $parameters
        );

        $forecastWeatherResponse = Http::get(
            'https://api.openweathermap.org/data/2.5/forecast',
            $parameters
        );

        return view('openweather', [
            'currentWeatherData' => $currentWeatherResponse->json(),
            'forecastWeatherData' => $forecastWeatherResponse->json(),
        ]);
    }

    public function geoWeather(Request $request): View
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
