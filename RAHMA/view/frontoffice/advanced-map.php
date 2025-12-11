<?php
require_once __DIR__ . '/../../controller/CommunityController.php';

$communityController = new CommunityController();

$communities = $communityController->getAllCommunities();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Advanced Impact Map - SDG Tracker</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        #advancedMap { height: 600px; }
        .map-controls { position: absolute; top: 10px; right: 10px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stats-panel { position: absolute; bottom: 20px; left: 20px; z-index: 1000; background: rgba(255,255,255,0.95); padding: 15px; border-radius: 8px; }
        .heatmap-legend { background: white; padding: 10px; border-radius: 5px; }
        .cluster-marker { background: rgba(255,0,0,0.3); border-radius: 50%; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi-globe"></i> SDG Tracker - Advanced Map
            </a>
        </div>
    </nav>

    <div class="container-fluid p-0 position-relative">
        <div id="advancedMap"></div>
        
        <!-- Map Controls -->
        <div class="map-controls">
            <h6>Map Layers</h6>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="heatmapToggle" checked>
                <label class="form-check-label" for="heatmapToggle">Impact Heatmap</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="communitiesToggle" checked>
                <label class="form-check-label" for="communitiesToggle">Communities</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="actionsToggle">
                <label class="form-check-label" for="actionsToggle">Recent Actions</label>
            </div>
            
            <h6 class="mt-3">Filter by SDG</h6>
            <select class="form-select form-select-sm" id="sdgFilter">
                <option value="all">All SDGs</option>
                <option value="13">SDG 13 - Climate Action</option>
                <option value="6">SDG 6 - Clean Water</option>
                <option value="7">SDG 7 - Clean Energy</option>
            </select>
        </div>

        <!-- Stats Panel -->
        <div class="stats-panel">
            <h6>Global Impact</h6>
            <div class="row text-center">
                <div class="col-3">
                    <div class="fw-bold text-primary" id="totalCo2">0</div>
                    <small>CO₂ Saved (kg)</small>
                </div>
                <div class="col-3">
                    <div class="fw-bold text-info" id="totalWater">0</div>
                    <small>Water Saved (L)</small>
                </div>
                <div class="col-3">
                    <div class="fw-bold text-success" id="totalPoints">0</div>
                    <small>Points</small>
                </div>
                <div class="col-3">
                    <div class="fw-bold text-warning" id="totalActions">0</div>
                    <small>Actions</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    
    <script>
        // Initialize advanced map
        const map = L.map('advancedMap').setView([20, 0], 2);
        
        // Add multiple tile layers
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        const satelliteLayer = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0','mt1','mt2','mt3']
        });

        // Layer control
        const baseMaps = {
            "Street Map": osmLayer,
            "Satellite": satelliteLayer
        };
        L.control.layers(baseMaps).addTo(map);

        // Heatmap layer
        const heatmapLayer = L.heatLayer([], {
            radius: 25,
            blur: 15,
            maxZoom: 17,
            gradient: {0.4: 'blue', 0.6: 'cyan', 0.7: 'lime', 0.8: 'yellow', 1.0: 'red'}
        }).addTo(map);

        // Marker cluster for communities
        const markers = L.markerClusterGroup();

        // Sample data - replace with actual API calls
        const communitiesData = <?php echo json_encode($communities); ?>;
        const impactData = [
            {lat: 40.7128, lng: -74.0060, intensity: 0.8}, // New York
            {lat: 51.5074, lng: -0.1278, intensity: 0.6},  // London
            {lat: 35.6762, lng: 139.6503, intensity: 0.9}, // Tokyo
            {lat: 48.8566, lng: 2.3522, intensity: 0.5},   // Paris
            {lat: -33.8688, lng: 151.2093, intensity: 0.7} // Sydney
        ];

        // Add heatmap data
        impactData.forEach(point => {
            heatmapLayer.addLatLng([point.lat, point.lng, point.intensity]);
        });

        // Add community markers with clustering
        communitiesData.forEach(community => {
            if (community.latitude && community.longitude) {
                const marker = L.marker([community.latitude, community.longitude])
                    .bindPopup(`
                        <strong>${community.name}</strong><br>
                        <small>${community.city}, ${community.country}</small><br>
                        Members: ${community.total_members}<br>
                        Points: ${community.total_points}<br>
                        <a href="community-detail.php?id=${community.id}" class="btn btn-sm btn-primary mt-1">View</a>
                    `);
                markers.addLayer(marker);
            }
        });
        map.addLayer(markers);

        // Real-time stats update
        function updateStats() {
            // Simulate real-time data - replace with actual API
            document.getElementById('totalCo2').textContent = (Math.random() * 10000).toFixed(0);
            document.getElementById('totalWater').textContent = (Math.random() * 50000).toFixed(0);
            document.getElementById('totalPoints').textContent = (Math.random() * 100000).toFixed(0);
            document.getElementById('totalActions').textContent = (Math.random() * 5000).toFixed(0);
        }

        // Update stats every 30 seconds
        updateStats();
        setInterval(updateStats, 30000);

        // Layer toggles
        document.getElementById('heatmapToggle').addEventListener('change', function(e) {
            if (e.target.checked) {
                map.addLayer(heatmapLayer);
            } else {
                map.removeLayer(heatmapLayer);
            }
        });

        document.getElementById('communitiesToggle').addEventListener('change', function(e) {
            if (e.target.checked) {
                map.addLayer(markers);
            } else {
                map.removeLayer(markers);
            }
        });
    </script>
</body>
</html>