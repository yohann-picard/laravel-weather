@use('Carbon\Carbon')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Weather') }}
        </h2>
    </x-slot>
    <form action="{{ route('openweather.both') }}" method="POST">
        @csrf
        <input type="text" name="location">
        <button type="submit">test</button>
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
        <p>Salut, il fait actuellement {{ $actualWeather['main']['temp'] }} degrés à
            {{ $currentWeatherData['name'] }}</p>
        @foreach ($forecastWeatherData['list'] as $jour)
            <p>Le {{ formated($jour['dt_txt']) }} il fera {{ $jour['main']['temp'] }} degrés</p>
        @endforeach
        <script>
            console.log(@json($forecastWeatherData))
            console.log(@json($currentWeatherData))
        </script>
    @endif
</x-app-layout>
