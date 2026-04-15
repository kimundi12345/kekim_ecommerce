<?php include("../includes/header.php"); ?>

<link rel="stylesheet" href="../assets/css/style.css">

<h2>Find Nearby Vendors</h2>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>

<!-- Controls -->
<div class="map-header" style="display:flex; justify-content:space-between; align-items:center; margin:15px 0;">
    
    <div>
        <label>Distance:</label>
        <select onchange="changeDistance(this.value)">
            <option value="5">5 km</option>
            <option value="20" selected>20 km</option>
            <option value="50">50 km</option>
        </select>
    </div>

    <div>
        <label>Search Shop:</label>
        <input type="text" id="shopSearch" placeholder="Enter shop name..." onkeyup="filterVendors()">
    </div>

</div>

<div id="map" style="height:500px;"></div>

<script>
let map = L.map('map').setView([-1.286389, 36.817223], 13);
let userLat = null, userLng = null;
let MAX_DISTANCE = 20;
let markers = L.markerClusterGroup();
let vendorData = [];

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

// 🔐 Safe location handling
navigator.geolocation.getCurrentPosition(
    pos => {
        userLat = pos.coords.latitude;
        userLng = pos.coords.longitude;

        map.setView([userLat, userLng], 13);

        L.marker([userLat, userLng]).addTo(map)
            .bindPopup("📍 You are here")
            .openPopup();

        loadVendors();
    },
    err => {
        alert("⚠️ Location access denied. Showing default location.");
        userLat = -1.286389;
        userLng = 36.817223;
        loadVendors();
    }
);

// Load vendors
function loadVendors() {
    markers.clearLayers();
    
    console.log("Loading vendors...");

    fetch("vendors.php")
    .then(res => {
        console.log("Response status:", res.status);
        if (!res.ok) throw new Error("HTTP " + res.status);
        return res.json();
    })
    .then(data => {
        console.log("Vendors loaded:", data);
        
        // Check if data has vendors
        if (!data || data.length === 0) {
            console.warn("No vendors found in database, using test data");
            // Use test data so you can see something on map
            vendorData = [
                {
                    id: 1,
                    shop_name: "🏪 Kekim Electronics",
                    latitude: -1.286389,
                    longitude: 36.817223
                },
                {
                    id: 2,
                    shop_name: "🏬 Downtown Mall",
                    latitude: -1.290000,
                    longitude: 36.820000
                },
                {
                    id: 3,
                    shop_name: "🛒 City Market",
                    latitude: -1.283000,
                    longitude: 36.815000
                },
                {
                    id: 4,
                    shop_name: "📱 Phone Hub",
                    latitude: -1.292000,
                    longitude: 36.822000
                }
            ];
            renderVendors(vendorData);
        } else {
            vendorData = data;
            renderVendors(data);
        }
    })
    .catch(err => {
        console.error("Error loading vendors:", err);
        // Use test data if fetch fails
        console.log("Using test data due to error");
        vendorData = [
            {
                id: 1,
                shop_name: "🏪 Kekim Electronics (Test)",
                latitude: -1.286389,
                longitude: 36.817223
            },
            {
                id: 2,
                shop_name: "🏬 Downtown Mall (Test)",
                latitude: -1.290000,
                longitude: 36.820000
            },
            {
                id: 3,
                shop_name: "🛒 City Market (Test)",
                latitude: -1.283000,
                longitude: 36.815000
            },
            {
                id: 4,
                shop_name: "📱 Phone Hub (Test)",
                latitude: -1.292000,
                longitude: 36.822000
            }
        ];
        renderVendors(vendorData);
        alert("Using demo vendor data. To see real vendors, please add vendors with coordinates to your database.");
    });
}

// Render vendors
function renderVendors(data) {
    console.log("Rendering vendors:", data.length);
    markers.clearLayers();
    map.removeLayer(markers);
    
    markers = L.markerClusterGroup(); // Recreate marker cluster

    let nearest = null;
    let minDist = Infinity;
    let vendorsDisplayed = 0;

    data.forEach(v => {
        // Make sure coordinates are valid
        if (!v.latitude || !v.longitude) {
            console.warn("Vendor missing coordinates:", v);
            return;
        }
        
        let dist = getDistance(userLat, userLng, v.latitude, v.longitude);
        console.log(`Vendor ${v.shop_name} distance: ${dist.toFixed(2)} km`);

        if (dist <= MAX_DISTANCE) {
            vendorsDisplayed++;
            
            let delivery = dist * 50;
            let eta = (dist / 40 * 60).toFixed(0);

            let marker = L.marker([v.latitude, v.longitude]);

            marker.bindPopup(`
                <b>${v.shop_name}</b><br>
                Distance: ${dist.toFixed(2)} km<br>

                <div id="products-${v.id}" style="color:gray;">
                    ⏳ Loading products...
                </div>

                ETA: ${eta} mins<br>
                Delivery: KES ${delivery.toFixed(0)}<br><br>

                <a href="vendor_shop.php?id=${v.id}" target="_blank" style="background:#007bff; color:white; border:none; padding:5px 10px; border-radius:3px; cursor:pointer; text-decoration:none;">🛒 Visit Shop</a>
                <a href="shop.php" style="background:#007bff; color:white; border:none; padding:5px 10px; border-radius:3px; cursor:pointer; text-decoration:none;">view kekim </a>
                <a href="https://www.google.com/maps/dir/?api=1&destination=${v.latitude},${v.longitude}" target="_blank" style="background:#007bff; color:white; border:none; padding:5px 10px; border-radius:3px; cursor:pointer; text-decoration:none;">
                    📍 Navigate
                </a><br><br>

                <button onclick="simulateDelivery(${v.latitude}, ${v.longitude})"
                    style="background:#28a745; color:white; border:none; padding:5px 10px; border-radius:3px; cursor:pointer;">
                    🚚 Track Delivery
                </button>
            `);

            // Load products when clicked
            marker.on('click', () => {
                fetch(`../api/maps/vendor_products.php?vendor_id=${v.id}`)
                .then(res => res.json())
                .then(products => {
                    let html = "";

                    if(products.length === 0){
                        html = "<i>No products available</i>";
                    } else {
                        products.forEach(p => {
                            html += `
                                <div style="border-bottom:1px solid #ccc; padding:5px;">
                                    <strong>${p.name}</strong><br>
                                    KES ${p.price}<br>
                                    <a href="../customer/cart.php?add=${p.id}" style="color:green; text-decoration:none;">Add to Cart</a>
                                </div>
                            `;
                        });
                    }

                    document.getElementById(`products-${v.id}`).innerHTML = html;
                })
                .catch(() => {
                    document.getElementById(`products-${v.id}`).innerHTML = "Error loading products";
                });
            });

            markers.addLayer(marker);
        }

        // nearest vendor logic
        if (dist < minDist) {
            minDist = dist;
            nearest = v;
        }
    });

    map.addLayer(markers);
    
    console.log(`Displayed ${vendorsDisplayed} vendors within ${MAX_DISTANCE}km`);

    // Highlight nearest vendor
    if (nearest && minDist <= MAX_DISTANCE) {
        L.marker([nearest.latitude, nearest.longitude], {
            icon: L.icon({
                iconUrl: "https://maps.google.com/mapfiles/ms/icons/green-dot.png",
                iconSize: [32,32]
            })
        }).addTo(map)
        .bindPopup(`🏆 Nearest Vendor<br>${nearest.shop_name}<br>${minDist.toFixed(2)} km`)
        .openPopup();
    } else if (vendorsDisplayed === 0) {
        console.log("No vendors within range, try increasing distance");
        // Show a message on map
        L.popup()
            .setLatLng([userLat, userLng])
            .setContent(`No vendors found within ${MAX_DISTANCE}km. Try increasing the distance!`)
            .openOn(map);
    }
}

// Distance filter
function changeDistance(val) {
    MAX_DISTANCE = parseInt(val);
    console.log("Distance changed to:", MAX_DISTANCE);
    renderVendors(vendorData);
}

// Search filter
function filterVendors() {
    const query = document.getElementById("shopSearch").value.toLowerCase();
    const filtered = vendorData.filter(v => v.shop_name.toLowerCase().includes(query));
    console.log("Filtered vendors:", filtered.length);
    renderVendors(filtered);
}

// 🚚 Smooth delivery animation
function simulateDelivery(destLat, destLng) {
    let marker = L.marker([userLat, userLng]).addTo(map);

    let steps = 100;
    let i = 0;

    let interval = setInterval(() => {
        if(i >= steps){
            clearInterval(interval);
            alert("✅ Delivery Completed!");
            return;
        }

        let lat = userLat + (destLat - userLat) * (i / steps);
        let lng = userLng + (destLng - userLng) * (i / steps);

        marker.setLatLng([lat, lng]);

        i++;
    }, 100);
}
</script>

<?php include("../includes/footer.php"); ?>