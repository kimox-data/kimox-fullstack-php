<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Map with Marker</title>
  
  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  
  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  
  <style>
    #map {
      height: 400px;
      width: 100%;
    }
  </style>
</head>
<body>

<div id="map"></div>

<script>
  // User latitude and longitude from API
  const latitude = 25.2925;
  const longitude = 51.5321;

  // Check if Leaflet library is available
  if (typeof L !== 'undefined') {
    // Initialize the map and set the view
    const map = L.map('map').setView([latitude, longitude], 13);

    // Add tile layer (map design)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);

    // Add a marker
    const marker = L.marker([latitude, longitude]).addTo(map);

    // Add popup to the marker
    marker.bindPopup(`<b>Location</b><br>Lat: ${latitude}, Lon: ${longitude}`).openPopup();
  } else {
    console.error("Leaflet library (L) is not available. Please check the library inclusion.");
  }
</script>

</body>
</html>
