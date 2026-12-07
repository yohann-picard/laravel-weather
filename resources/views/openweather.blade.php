@use('Carbon\Carbon')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Weather') }}
        </h2>
    </x-slot>

    <form action="{{ route('openweather.search') }}" method="GET">
        <input type="text" name="location" value="{{ request('location') }}" required>

        <button type="submit">
            Rechercher
        </button>
    </form>

    <x-geolocalisation />

    @if (isset($currentWeatherData['main'], $forecastWeatherData['city'], $forecastWeatherData['list']))
        @php
            $actualWeather = $currentWeatherData;

            function formated($date)
            {
                return Carbon::parse($date, 'UTC')->locale('fr')->isoFormat('dddd D MMMM [à] H[h]mm');
            }
        @endphp

        <div>
            <h1 class="text-white text-lg">
                {{ $actualWeather['name'] }}
            </h1>

            @auth
                <form action="{{ route('openweather.favorite') }}" method="POST">
                    @csrf
                    <input type="hidden" name="location" value="{{ $location }}">
                    <input type="hidden" name="name" value="{{ $actualWeather['name'] }}">
                    <input type="hidden" name="slug" value="{{ $slug }}">
                    <input type="hidden" name="latitude" value="{{ $actualWeather['coord']['lat'] }}">
                    <input type="hidden" name="longitude" value="{{ $actualWeather['coord']['lon'] }}">
                    <button id="addFav" type="submit">
                        {{ $isFav ? 'Remove fav' : 'Add to fav' }}
                    </button>
                </form>
            @endauth
        </div>

        <p>Salut, il fait actuellement {{ $actualWeather['main']['temp'] }} degrés {{ $actualWeather['name'] }}</p>

        @foreach ($forecastWeatherData['list'] as $jour)
            <p>Le {{ formated($jour['dt_txt']) }}, il fera {{ $jour['main']['temp'] }} degrés</p>
        @endforeach

        <script>
            console.log(@json($forecastWeatherData))
            console.log(@json($currentWeatherData))
        </script>
    @endif
</x-app-layout>
