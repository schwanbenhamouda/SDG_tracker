<?php
// Include necessary controllers
require_once __DIR__ . '/../../controller/CommunityController.php';
require_once __DIR__ . '/../../controller/CommunityMemberController.php';
require_once __DIR__ . '/../../model/Community.php';
require_once __DIR__ . '/../../model/CommunityMember.php';

$communityController = new CommunityController();
$memberController = new CommunityMemberController();
$communities = $communityController->getAllCommunities();

// Handle form submissions
if ($_POST) {
    if (isset($_POST['join_community'])) {
        $member = new CommunityMember(
            null,
            $_POST['user_id'], // Replace with actual user ID from session
            $_POST['community_id'],
            'member'
        );
        
    }
    
    if (isset($_POST['create_community'])) {
        $community = new Community(
            null,
            $_POST['name'],
            $_POST['description'],
            $_POST['type'],
            $_POST['country'],
            $_POST['city'],
            $_POST['latitude'] ?: 0,
            $_POST['longitude'] ?: 0,
            $_POST['created_by'], // Replace with actual user ID from session
            null,
            0,
            0
        );
        
        $result = $communityController->createCommunity($community);
        
        if ($result) {
            // Handle image upload if provided
            if (isset($_FILES['community_image']) && $_FILES['community_image']['error'] === UPLOAD_ERR_OK) {
                $imageName = $communityController->handleImageUpload($_FILES['community_image'], $result);
                if ($imageName) {
                    $communityController->updateCommunityImage($result, $imageName);
                }
            }
            
            $success_message = "Community created successfully!";
            header("Location: communities.php");
            exit();
        } else {
            $error_message = "Failed to create community.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>SDG Tracker - Communities</title>

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">
        <link href="css/templatemo-topic-listing.css" rel="stylesheet">
        
        <!-- Leaflet CSS for Map -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <style>
            #map { 
                height: 400px; 
                width: 100%;
                border-radius: 10px;
                margin-bottom: 20px;
            }
            .community-image {
                width: 100%;
                height: 200px;
                object-fit: cover;
                border-radius: 8px;
                margin-bottom: 15px;
            }
            .image-preview {
                max-width: 100%;
                max-height: 200px;
                margin-top: 10px;
                display: none;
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
                                <a class="nav-link active" href="communities.php">Communities</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="map.php">Impact Map</a>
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

            <!-- Display Messages -->
            <!-- Display Messages -->
<?php if (isset($success_message)): ?>
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2" style="font-size: 1.2rem;"></i>
            <div>
                <h6 class="alert-heading mb-1">Success!</h6>
                <p class="mb-0"><?php echo $success_message; ?></p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.2rem;"></i>
            <div>
                <h6 class="alert-heading mb-1">Oops!</h6>
                <p class="mb-0"><?php echo $error_message; ?></p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

            <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-12 mx-auto">
                            <h1 class="text-white text-center">Join Sustainable Communities</h1>
                            <h6 class="text-center">Connect with like-minded people and make a bigger impact together</h6>
                        </div>
                    </div>
                </div>
            </section>

            <section class="explore-section section-padding" id="section_2">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="mb-4">Browse Communities</h2>
                            <p class="mb-5">Find communities that match your interests and location</p>
                        </div>
                    </div>

                    <!-- Community Map -->
                    <div class="row mb-5">
                        <div class="col-12">
                            <div id="map"></div>
                        </div>
                    </div>

                    <!-- Community Filter Tabs -->
                    <div class="row mb-5">
                        <div class="col-12">
                            <ul class="nav nav-tabs" id="communityTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all-tab-pane" type="button">All Communities</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="school-tab" data-bs-toggle="tab" data-bs-target="#school-tab-pane" type="button">Schools</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="business-tab" data-bs-toggle="tab" data-bs-target="#business-tab-pane" type="button">Businesses</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="neighborhood-tab" data-bs-toggle="tab" data-bs-target="#neighborhood-tab-pane" type="button">Neighborhoods</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="ngo-tab" data-bs-toggle="tab" data-bs-target="#ngo-tab-pane" type="button">NGOs</button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Communities Grid -->
                    <div class="tab-content" id="communityTabContent">
                        <div class="tab-pane fade show active" id="all-tab-pane" role="tabpanel">
                            <div class="row">
                                <?php if (!empty($communities)): ?>
                                    <?php foreach ($communities as $community): ?>
                                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="community-detail.php?id=<?php echo $community->getId(); ?>">
                                                    <?php if ($community->getImage()): ?>
                                                        <img src="uploads/communities/thumbnails/<?php echo htmlspecialchars($community->getImage()); ?>" 
                                                             class="community-image" alt="<?php echo htmlspecialchars($community->getName()); ?>">
                                                    <?php else: ?>
                                                        <img src="images/topics/undraw_environment_iaus.png" 
                                                             class="community-image" alt="Default Community Image">
                                                    <?php endif; ?>
                                                    
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2"><?php echo htmlspecialchars($community->getName()); ?></h5>
                                                            <p class="mb-0"><?php echo htmlspecialchars($community->getDescription()); ?></p>
                                                        </div>
                                                        <span class="badge bg-education rounded-pill ms-auto"><?php echo $community->getTotalMembers(); ?></span>
                                                    </div>
                                                    <div class="community-stats mt-3">
                                                        <small class="text-muted">
                                                            <i class="bi-geo-alt"></i> 
                                                            <?php echo htmlspecialchars($community->getCity()); ?>, <?php echo htmlspecialchars($community->getCountry()); ?> • 
                                                            <i class="bi-people"></i> <?php echo $community->getTotalMembers(); ?> members
                                                        </small>
                                                    </div>
                                                </a>
                                                <div class="d-flex justify-content-between mt-3">
                                                    <span class="badge bg-success">Active</span>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="community_id" value="<?php echo $community->getId(); ?>">
                                                        <input type="hidden" name="user_id" value="1"> <!-- Replace with actual user ID from session -->
                                                        <button type="submit" name="join_community" class="btn custom-btn">Join Community</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="col-12 text-center">
                                        <p>No communities found. Be the first to create one!</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Create Community CTA -->
                    <div class="row mt-5">
                        <div class="col-12 text-center">
                            <div class="custom-block bg-white shadow-lg p-5">
                                <h3 class="mb-3">Can't find your community?</h3>
                                <p class="mb-4">Start your own sustainable community and invite others to join your mission</p>
                                <button type="button" class="btn custom-btn" data-bs-toggle="modal" data-bs-target="#createCommunityModal">
                                    Create New Community
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Create Community Modal -->
        <div class="modal fade" id="createCommunityModal" tabindex="-1" aria-labelledby="createCommunityModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createCommunityModalLabel">Create New Community</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Community Name *</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="type" class="form-label">Type *</label>
                                        <select class="form-control" id="type" name="type" required>
                                            <option value="school">School</option>
                                            <option value="business">Business</option>
                                            <option value="neighborhood">Neighborhood</option>
                                            <option value="ngo">NGO</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="community_image" class="form-label">Community Image</label>
                                        <input type="file" class="form-control" id="community_image" name="community_image" accept="image/*">
                                        <img id="imagePreview" class="image-preview" src="#" alt="Image preview">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="country" class="form-label">Country *</label>
                                        <input type="text" class="form-control" id="country" name="country" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="city" class="form-label">City *</label>
                                        <input type="text" class="form-control" id="city" name="city" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Location on Map</label>
                                        <div id="locationMap" style="height: 200px; border-radius: 8px;"></div>
                                        <small class="text-muted">Click on the map to set your community location</small>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="latitude" class="form-label">Latitude</label>
                                                <input type="text" class="form-control" id="latitude" name="latitude" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="longitude" class="form-label">Longitude</label>
                                                <input type="text" class="form-control" id="longitude" name="longitude" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="created_by" value="1"> <!-- Replace with actual user ID from session -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="create_community" class="btn custom-btn">Create Community</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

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
                            <li><a href="index.php" class="site-footer-link">Home</a></li>
                            <li><a href="communities.php" class="site-footer-link">Communities</a></li>
                            <li><a href="map.php" class="site-footer-link">Impact Map</a></li>
                            <li><a href="challenges.php" class="site-footer-link">Challenges</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6">
                        <h6 class="site-footer-title mb-3">Support</h6>
                        <ul class="site-footer-links">
                            <li><a href="#" class="site-footer-link">Help Center</a></li>
                            <li><a href="#" class="site-footer-link">Contact Us</a></li>
                            <li><a href="#" class="site-footer-link">Privacy Policy</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                        <p class="copyright-text">© 2024 SDG Tracker. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>

        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/click-scroll.js"></script>
        <script src="js/custom.js"></script>
        
        <!-- Leaflet JS for Map -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        
        <script>
            // Main Communities Map
            const map = L.map('map').setView([0, 0], 2);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Add community markers to the map
            <?php if (!empty($communities)): ?>
                <?php foreach ($communities as $community): ?>
                    <?php if ($community->getLatitude() && $community->getLongitude()): ?>
                        L.marker([<?php echo $community->getLatitude(); ?>, <?php echo $community->getLongitude(); ?>])
                            .addTo(map)
                            .bindPopup('<b><?php echo addslashes($community->getName()); ?></b><br><?php echo addslashes($community->getCity()); ?>, <?php echo addslashes($community->getCountry()); ?>');
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            // Location picker map in modal
            let locationMap, locationMarker;
            
            $('#createCommunityModal').on('shown.bs.modal', function () {
                if (!locationMap) {
                    locationMap = L.map('locationMap').setView([0, 0], 2);
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors'
                    }).addTo(locationMap);

                    locationMap.on('click', function(e) {
                        const lat = e.latlng.lat;
                        const lng = e.latlng.lng;
                        
                        $('#latitude').val(lat);
                        $('#longitude').val(lng);
                        
                        if (locationMarker) {
                            locationMap.removeLayer(locationMarker);
                        }
                        
                        locationMarker = L.marker([lat, lng]).addTo(locationMap);
                    });
                } else {
                    locationMap.invalidateSize();
                }
            });

            // Image preview functionality
            document.getElementById('community_image').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = document.getElementById('imagePreview');
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                }
            });


        
// Auto-dismiss messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert, .toast, .floating-banner');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
    </body>
</html>