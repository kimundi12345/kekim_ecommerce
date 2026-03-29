<?php include("../includes/header.php"); ?>

<h2>Find Nearby Vendors <link rel="stylesheet" href="../assets/css/style.css"></h2>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>

<!-- Map Header with Controls -->
<div class="map-header" style="display:flex; justify-content:space-between; align-items:center; margin:15px 0;">
    <h2>📍 Find Vendors Near You</h2>
    <div class="controls" style="display:flex; gap:15px; align-items:center;">
        <div>
            <label> <link rel="stylesheet" href="../assets/css/style.css">Distance:</label>
            <select onchange="changeDistance(this.value)">
                <option value="5">5 km</option>
                <option value="10" selected>10 km</option>
                <option value="10000">10000 km</option>
            </select>
        </div>
        <div>
            <label>Search Shop:</label>
            <input type="text" id="shopSearch" placeholder="Enter shop name..." onkeyup="filterVendors()">
        </div>
    </div>
</div>

<div id="map" style="height:500px;"></div>

<script>
let map = L.map('map').setView([-1.286389, 36.817223], 13);
let userLat, userLng;
let MAX_DISTANCE = 5;
let markers = L.markerClusterGroup();
let vendorData = []; // store vendors globally

// Map tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
}).addTo(map);

// Distance formula
function getDistance(lat1, lon1, lat2, lon2) {
    const R = 6371;
    const dLat = (lat2-lat1) * Math.PI/180;
    const dLon = (lon2-lon1) * Math.PI/180;

    const a =
        Math.sin(dLat/2)**2 +
        Math.cos(lat1*Math.PI/180) *
        Math.cos(lat2*Math.PI/180) *
        Math.sin(dLon/2)**2;

    return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

// Get user location
navigator.geolocation.getCurrentPosition(pos => {
    userLat = pos.coords.latitude;
    userLng = pos.coords.longitude;

    map.setView([userLat, userLng], 13);

    L.marker([userLat, userLng]).addTo(map)
        .bindPopup("📍 You are here")
        .openPopup();

    loadVendors();
});

function loadVendors() {
    markers.clearLayers();

    fetch("vendors.php")
    .then(res => res.json())
    .then(data => {
        vendorData = data; // save vendors for search
        renderVendors(data);
    });
}

function renderVendors(data) {
    markers.clearLayers();

    let nearest = null;
    let minDist = Infinity;

    data.forEach(v => {
        let dist = getDistance(userLat, userLng, v.latitude, v.longitude);

        if (dist <= MAX_DISTANCE) {
            let delivery = dist * 50;
            let marker = L.marker([v.latitude, v.longitude]);

            marker.bindPopup(`
                <b>${v.shop_name}</b><br>
                Distance: ${dist.toFixed(2)} km<br>
                Delivery: KES ${delivery.toFixed(0)}<br>
                <button onclick="simulateDelivery(${v.latitude}, ${v.longitude})">
                    🚚 Track Delivery
                </button>
            `);

            markers.addLayer(marker);
        }

        if (dist < minDist) {
            minDist = dist;
            nearest = v;
        }
    });

    map.addLayer(markers);

    // Highlight nearest vendor
    if (nearest) {
        L.marker([nearest.latitude, nearest.longitude], {
            icon: L.icon({
                iconUrl: "https://maps.google.com/mapfiles/ms/icons/green-dot.png",
                iconSize: [32,32]
            })
        }).addTo(map)
        .bindPopup(`🏆 Nearest Vendor<br>${nearest.shop_name}<br>${minDist.toFixed(2)} km`)
        .openPopup();
    }
}

// Change radius
function changeDistance(val) {
    MAX_DISTANCE = val;
    renderVendors(vendorData);
}

// Search filter
function filterVendors() {
    const query = document.getElementById("shopSearch").value.toLowerCase();
    const filtered = vendorData.filter(v => v.shop_name.toLowerCase().includes(query));
    renderVendors(filtered);
}

// Delivery simulation
function simulateDelivery(destLat, destLng) {
    let marker = L.marker([userLat, userLng]).addTo(map);

    let steps = 50;
    let latStep = (destLat - userLat)/steps;
    let lngStep = (destLng - userLng)/steps;

    let i = 0;

    let interval = setInterval(() => {
        if(i >= steps){
            clearInterval(interval);
            alert("✅ Delivery Arrived!");
            return;
        }

        marker.setLatLng([
            userLat + latStep * i,
            userLng + lngStep * i
        ]);
        i++;
    }, 200);
}
</script>

<?php include("../includes/footer.php"); ?>
