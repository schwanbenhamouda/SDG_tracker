<?php
session_start();
require_once __DIR__ . '/../../controller/CommunityController.php';

$communityController = new CommunityController();
$communities = $communityController->getAllCommunities();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SDG Tracker - Impact Map</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link href="css/templatemo-topic-listing.css" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #impactMap {
            height: 500px;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .map-legend {
            background: white;
            padding: 1rem;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 10px;
        }
    </style>
</head>
<body id="top">
    <main>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <i class="bi-globe"></i>
                    <span>SDG Tracker</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-lg-5 me-lg-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="../../../../SDG Tracker/View/FrontOffice/index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="communities.php">Communities</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="map.php">Impact Map</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="challenges.php">Challenges</a>
                        </li>
                        
                    </ul>

                    <div class="d-none d-lg-block">
                        <a href="profile.php" class="navbar-icon bi-person smoothscroll"></a>
                    </div>
                </div>
            </div>
        </nav>

        <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-12 mx-auto">
                        <h1 class="text-white text-center">Global Impact Map</h1>
                        <h6 class="text-center">See sustainable actions and communities around the world</h6>
                    </div>
                </div>
            </div>
        </section>

        <section class="explore-section section-padding" id="section_2">
            <div class="container">
                <!-- Map Controls -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3>Global Sustainability Impact</h3>
                            <div class="filter-controls">
                                <select class="form-select me-2" style="width: auto; display: inline-block;">
                                    <option>All SDGs</option>
                                    <option>SDG 13 - Climate Action</option>
                                    <option>SDG 6 - Clean Water</option>
                                    <option>SDG 7 - Clean Energy</option>
                                </select>
                                <select class="form-select" style="width: auto; display: inline-block;">
                                    <option>All Community Types</option>
                                    <option>Schools</option>
                                    <option>Businesses</option>
                                    <option>Neighborhoods</option>
                                    <option>NGOs</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Map Container -->
                <div class="row">
                    <div class="col-lg-8 col-12">
                        <div id="impactMap"></div>
                    </div>
                    <div class="col-lg-4 col-12">
                        <div class="map-legend">
                            <h5 class="mb-3">Map Legend</h5>
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #4CAF50;"></div>
                                <span>High Impact Area</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #FFC107;"></div>
                                <span>Medium Impact Area</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #FF5722;"></div>
                                <span>Low Impact Area</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #2196F3; border: 2px solid #0b5ed7;"></div>
                                <span>Active Community</span>
                            </div>
                            
                            <hr class="my-3">
                            
                            <h6 class="mb-2">Global Stats</h6>
                            <div class="global-stats">
                                <div class="stat-item mb-2">
                                    <small><strong>Total Communities:</strong> <?php echo count($communities); ?></small>
                                </div>
                                <div class="stat-item mb-2">
                                    <small><strong>Total Members:</strong> 
                                        <?php 
                                        $total_members = 0;
                                        foreach ($communities as $community) {
                                            $total_members += $community->getTotalMembers();
                                        }
                                        echo $total_members;
                                        ?>
                                    </small>
                                </div>
                                <div class="stat-item mb-2">
                                    <small><strong>Total Points:</strong> 
                                        <?php 
                                        $total_points = 0;
                                        foreach ($communities as $community) {
                                            $total_points += $community->getTotalPoints();
                                        }
                                        echo $total_points;
                                        ?>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activities -->
                        <div class="custom-block bg-white shadow-lg mt-4">
                            <h5 class="mb-3">Recent Activities</h5>
                            <div class="activity-list">
                                <?php if (!empty($communities)): ?>
                                    <?php foreach (array_slice($communities, 0, 3) as $community): ?>
                                        <div class="activity-item border-bottom pb-2 mb-2">
                                            <small><strong><?php echo htmlspecialchars($community->getName()); ?></strong> has <?php echo $community->getTotalMembers(); ?> members</small>
                                            <br><small class="text-muted"><?php echo htmlspecialchars($community->getCity()); ?>, <?php echo htmlspecialchars($community->getCountry()); ?></small>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted">No communities yet.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Communities -->
                <div class="row mt-5">
                    <div class="col-12">
                        <h4 class="mb-4">Top Performing Communities</h4>
                        <div class="row">
                            <?php if (!empty($communities)): ?>
                                <?php foreach (array_slice($communities, 0, 3) as $community): ?>
                                    <div class="col-md-4 mb-4">
                                        <div class="custom-block bg-white shadow-lg text-center p-4">
                                            <h5><?php echo htmlspecialchars($community->getName()); ?></h5>
                                            <p class="mb-2"><?php echo htmlspecialchars($community->getCity()); ?>, <?php echo htmlspecialchars($community->getCountry()); ?></p>
                                            <div class="community-stats">
                                                <span class="badge bg-success me-2"><?php echo $community->getTotalPoints(); ?> pts</span>
                                                <span class="badge bg-primary"><?php echo $community->getTotalMembers(); ?> members</span>
                                            </div>
                                            <a href="community-detail.php?id=<?php echo $community->getId(); ?>" class="btn custom-btn mt-3">View Community</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12 text-center">
                                    <p>No communities found.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-12 mb-4 pb-2">
                    <a class="navbar-brand mb-2" href="index.php">
                        <i class="bi-globe"></i>
                        <span>SDG Tracker</span>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-6">
                    <h6 class="site-footer-title mb-3">Resources</h6>
                    <ul class="site-footer-links">
                        <li class="site-footer-link-item">
                            <a href="../../../../SDG Tracker/View/FrontOffice/index.php" class="site-footer-link">Home</a>
                        </li>
                        <li class="site-footer-link-item">
                            <a href="communities.php" class="site-footer-link">Communities</a>
                        </li>
                        <li class="site-footer-link-item">
                            <a href="map.php" class="site-footer-link">Impact Map</a>
                        </li>
                        <li class="site-footer-link-item">
                            <a href="challenges.php" class="site-footer-link">Challenges</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                    <h6 class="site-footer-title mb-3">Information</h6>
                    <p class="text-white d-flex mb-1">
                        <a href="tel: 305-240-9671" class="site-footer-link">
                            305-240-9671
                        </a>
                    </p>
                    <p class="text-white d-flex">
                        <a href="mailto:info@company.com" class="site-footer-link">
                            info@company.com
                        </a>
                    </p>
                </div>
                <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                    <p class="copyright-text">Copyright © 2024 SDG Tracker. All rights reserved.
                    <br><br>Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize the map
        var map = L.map('impactMap').setView([20, 0], 2);

        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Sample data for communities - replace with actual data from your database
        var communitiesData = [
            <?php foreach ($communities as $community): ?>
                {
                    id: <?php echo $community->getId(); ?>,
                    name: "<?php echo addslashes($community->getName()); ?>",
                    lat: <?php echo $community->getLatitude() ?: '0'; ?>,
                    lng: <?php echo $community->getLongitude() ?: '0'; ?>,
                    type: "<?php echo $community->getType(); ?>",
                    members: <?php echo $community->getTotalMembers(); ?>,
                    points: <?php echo $community->getTotalPoints(); ?>,
                    city: "<?php echo addslashes($community->getCity()); ?>",
                    country: "<?php echo addslashes($community->getCountry()); ?>"
                },
            <?php endforeach; ?>
        ];

        // Add markers for each community
        communitiesData.forEach(function(community) {
            if (community.lat && community.lng && community.lat != 0 && community.lng != 0) {
                var color = community.points > 1000 ? '#4CAF50' : 
                           community.points > 500 ? '#FFC107' : '#FF5722';
                
                var marker = L.circleMarker([community.lat, community.lng], {
                    color: color,
                    fillColor: color,
                    fillOpacity: 0.7,
                    radius: 8
                }).addTo(map);

                marker.bindPopup(`
                    <strong>${community.name}</strong><br>
                    <small>${community.city}, ${community.country}</small><br>
                    Type: ${community.type}<br>
                    Members: ${community.members}<br>
                    Points: ${community.points}<br>
                    <a href="community-detail.php?id=${community.id}" class="btn btn-sm btn-primary mt-1">View Community</a>
                `);
            }
        });
    </script>

    <!-- JAVASCRIPT FILES -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/click-scroll.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>