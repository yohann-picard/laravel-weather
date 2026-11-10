@vite('resources/css/app.css')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body class="bg-gradient-to-t from-[#06798e] to-[#089cb6] min-h-screen">
    <form action="{{ route('openweather.both') }}" method="POST">
        @csrf
        <input type="text" name="location">
        <button type="submit">test</button>
    </form>
    <x-geolocalisation/>
    @php use Carbon\Carbon; @endphp
    @if (isset($weatherdata['city']))
        @php
            $actualWeather = $weatherdata['list'][0];
            function formated($date)
            {
                return Carbon::parse($date, 'UTC')->locale('fr')->isoFormat('dddd D MMMM [à] H[h]mm');
            }
        @endphp
        <p>Salut, il fait actuellement {{ $actualWeather['main']['temp'] }} degrés à
            {{ $weatherdata['city']['name'] }}</p>
        @foreach ($weatherdata['list'] as $jour)
            <p>Le {{ formated($jour['dt_txt']) }} il fera {{ $jour['main']['temp'] }} degrés</p>
        @endforeach
        <script>
            console.log(@json($weatherdata))
        </script>
    @endif
</body>

</html>
