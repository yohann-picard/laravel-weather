<form id="gpsForm" action="/openweather/forecast" method="POST">
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lon" id="lon">

    <button type="button" id="gpsButton">Use GPS</button>
</form>

<script>
    document.getElementById('gpsButton').addEventListener('click', () => {
        if (!navigator.geolocation) {
            alert('Geolocation not supported or blocked');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                // document.getElementById('lat').value = position.coords.latitude;
                // document.getElementById('lon').value = position.coords.longitude;

                // document.getElementById('gpsForm').submit();
                console.log(position.coords.latitude, position.coords.longitude)
            }
        );
    });
</script>