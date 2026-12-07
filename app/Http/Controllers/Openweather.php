<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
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

        $currentWeatherData = $currentWeatherResponse->json();
        $forecastWeatherData = $forecastWeatherResponse->json();

        $slug = null;
        $isFav = false;

        if (isset($currentWeatherData['id'], $currentWeatherData['name'])) {
            $slug = Str::slug($currentWeatherData['name'])
                .'-'
                .$currentWeatherData['id'];

            if ($request->user()) {
                $isFav = $request->user()
                    ->places()
                    ->where('places.slug', $slug)
                    ->wherePivot('is_favorite', true)
                    ->exists();
            }
        }

        return view('openweather', [
            'currentWeatherData' => $currentWeatherData,
            'forecastWeatherData' => $forecastWeatherData,
            'location' => $location,
            'slug' => $slug,
            'isFav' => $isFav,
        ]);
    }

    public function toggleFavorite(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $place = Place::firstOrCreate(
            [
                'slug' => $validated['slug'],
            ],
            [
                'name' => $validated['name'],
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
            ]
        );

        $isFavorite = $request->user()
            ->places()
            ->where('places.id', $place->id)
            ->wherePivot('is_favorite', true)
            ->exists();

        $places = $request->user()->places();

        if ($isFavorite) {
            $places->updateExistingPivot($place->id, [
                'is_favorite' => false,
            ]);
        } else {
            $places->syncWithoutDetaching([
                $place->id => [
                    'is_favorite' => true,
                ],
            ]);
        }

        return redirect()->route('openweather.search', [
            'location' => $validated['location'],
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