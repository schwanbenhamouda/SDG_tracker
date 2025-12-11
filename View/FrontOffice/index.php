<?php
session_start();
require_once __DIR__ . '/../../controller/UserController.php';
require_once __DIR__ . '/../../controller/BadgeController.php';
require_once __DIR__ . '/../../controller/UserBadgeController.php';
require_once __DIR__ . '/../../controller/ChallengeController.php';

$userController = new UserController();
$badgeController = new BadgeController();
$userBadgeController = new UserBadgeController();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = null;
$userBadges = [];

if ($isLoggedIn) {
    $currentUser = $userController->getUserById($_SESSION['user_id']);
    $userBadges = $userBadgeController->getBadgesByUser($_SESSION['user_id']);
}
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Track and improve your sustainability impact with SDG Tracker">
        <meta name="author" content="SDG Tracker Team">
        <title>SDG Tracker - Your Personal Sustainability Platform</title>

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">
        <link href="css/templatemo-topic-listing.css" rel="stylesheet">
        
        <style>
            .sdg-badge {
                background-color: #169F53;
                color: white;
                padding: 3px 8px;
                border-radius: 4px;
                font-size: 0.8rem;
                margin-right: 5px;
                display: inline-block;
            }
            
            .sdg-color-1 { background-color: #E5243B; }
            .sdg-color-2 { background-color: #DDA63A; }
            .sdg-color-3 { background-color: #4C9F38; }
            .sdg-color-4 { background-color: #C5192D; }
            .sdg-color-5 { background-color: #FF3A21; }
            .sdg-color-6 { background-color: #26BDE2; }
            .sdg-color-7 { background-color: #FCC30B; }
            .sdg-color-8 { background-color: #A21942; }
            .sdg-color-9 { background-color: #FD6925; }
            .sdg-color-10 { background-color: #DD1367; }
            .sdg-color-11 { background-color: #FD9D24; }
            .sdg-color-12 { background-color: #BF8B2E; }
            .sdg-color-13 { background-color: #3F7E44; }
            .sdg-color-14 { background-color: #0A97D9; }
            .sdg-color-15 { background-color: #56C02B; }
            .sdg-color-16 { background-color: #00689D; }
            .sdg-color-17 { background-color: #19486A; }
            
            .custom-block-image {
                height: 200px;
                object-fit: cover;
                width: 100%;
            }
            
            .hero-image {
                height: 250px;
                object-fit: cover;
                width: 100%;
            }



          
            .user-profile-widget {
                background: rgba(255,255,255,0.1);
                padding: 15px;
                border-radius: 10px;
                backdrop-filter: blur(10px);
            }
            .level-badge {
                display: inline-block;
                padding: 5px 15px;
                border-radius: 20px;
                font-weight: bold;
                font-size: 12px;
            }
            .level-bronze { background: #CD7F32; color: white; }
            .level-silver { background: #C0C0C0; color: white; }
            .level-gold { background: #FFD700; color: #333; }
            .points-display {
                font-size: 24px;
                font-weight: bold;
                color: #fff;
            }
            .badge-mini {
                width: 40px;
                height: 40px;
                margin: 5px;
                border-radius: 50%;
                display: inline-block;
            }
            .leaderboard-card {
                background: white;
                padding: 20px;
                border-radius: 10px;
                margin-bottom: 20px;
            }
            .rank-number {
                font-size: 48px;
                font-weight: bold;
                color: #13547a;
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
                    <div class="d-lg-none ms-auto me-4">
                        <a href="login.php" class="navbar-icon bi-person smoothscroll"></a>
                    </div>
    
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
    
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-lg-5 me-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_1">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_2">Browse Actions</a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_4">FAQs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_5">Contact</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Dashboard</a>
                                <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                                    <li><a class="dropdown-item" href="listActions.php">Eco Actions</a></li>
                                    <li><a class="dropdown-item" href="list_sdgs.php">SDGs</a></li>
                                    <li><a class="dropdown-item " href="action_sdg_mappings.php">Action SDG Mappings</a></li>
                                    <li><a class="dropdown-item" href="../../../SDG Tracker/personne4/personne4/view/front_office/listanalyse.php">Analytics</a></li>

                                    <li><a class="dropdown-item" href="../../../SDG Tracker/personne4/personne4/view/front_office/listintegration.php">Integrations</a></li>
                                    <li><a class="dropdown-item" href="contact.html">Contact Form</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Community</a>
                                <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                                    <li><a class="dropdown-item" href="../../../SDG Tracker/RAHMA/view/frontoffice/communities.php">Communities</a></li>
                                    <li><a class="dropdown-item" href="../../../SDG Tracker/RAHMA/view/frontoffice/map.php">Impact Map</a></li>
                                    <li><a class="dropdown-item " href="../../../SDG Tracker/RAHMA/view/frontoffice/challenges.php">Challanges</a></li>
                                </ul>
                            </li>
                            
                        </ul>
                        <div class="d-none d-lg-block">
                            <a href="login.php" class="navbar-icon bi-person smoothscroll"></a>
                        </div>
                    </div>
                </div>
            </nav>
            
            <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-12 mx-auto">
                            <h1 class="text-white text-center">Track. Improve. Impact.</h1>
                            <h6 class="text-center">Your personal sustainability journey starts here</h6>

                            <?php if ($isLoggedIn): ?>
                            <!-- User Stats Widget -->
                            <div class="user-profile-widget mt-4 text-center">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="points-display"><?php echo $currentUser->getTotalPoints(); ?></div>
                                        <small class="text-white">Total Points</small>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="level-badge level-<?php echo strtolower($currentUser->getCurrentLevel()); ?>">
                                            <?php echo strtoupper($currentUser->getCurrentLevel()); ?>
                                        </span>
                                        <br><small class="text-white">Current Level</small>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="points-display"><?php echo count($userBadges); ?></div>
                                        <small class="text-white">Badges Earned</small>
                                    </div>
                                </div>
                            </div>
                            <?php else: ?>
                            <!-- Call to Action for Non-logged Users -->
                            <div class="text-center mt-4">
                                <a href="login.php" class="btn btn-outline-light btn-lg">Login</a>
                            </div>
                            <?php endif; ?>


                            <form method="get" action="search.php" class="custom-form mt-4 pt-2 mb-lg-0 mb-5" role="search">
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bi-search" id="basic-addon1"></span>
                                    <input name="keyword" type="search" class="form-control" id="keyword" 
                                           placeholder="Search SDG topics, actions, challenges..." aria-label="Search">
                                    <button type="submit" class="form-control">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <section class="featured-section">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-12 mb-4 mb-lg-0">
                            <div class="custom-block bg-white shadow-lg">
                                <a href="topics-detail.html">
                                    <div class="d-flex">
                                        <div>
                                            <h5 class="mb-2">Daily Eco Actions</h5>
                                            <p class="mb-0">Track your everyday sustainable choices and see their impact on global goals.</p>
                                        </div>
                                        <span class="badge bg-design rounded-pill ms-auto">50+</span>
                                    </div>
                                    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Sustainable living">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-6 col-12">
                            <div class="custom-block custom-block-overlay">
                                <div class="d-flex flex-column h-100">
                                    <img src="https://images.unsplash.com/photo-1559028012-481c04fa702d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="hero-image img-fluid" alt="Community project">

                                    <div class="custom-block-overlay-text d-flex">
                                        <div>
                                            <h5 class="text-white mb-2">Community Impact</h5>
                                            <p class="text-white">Join forces with others to multiply your sustainability impact. Track collective progress toward the UN Sustainable Development Goals.</p>
                                            <a href="topics-detail.html" class="btn custom-btn mt-2 mt-lg-3">Join Community</a>
                                        </div>
                                        <span class="badge bg-finance rounded-pill ms-auto">1.2K</span>
                                    </div>

                                    <div class="social-share d-flex">
                                        <p class="text-white me-4">Share your impact:</p>
                                        <ul class="social-icon">
                                            <li class="social-icon-item">
                                                <a href="#" class="social-icon-link bi-twitter"></a>
                                            </li>
                                            <li class="social-icon-item">
                                                <a href="#" class="social-icon-link bi-facebook"></a>
                                            </li>
                                            <li class="social-icon-item">
                                                <a href="#" class="social-icon-link bi-linkedin"></a>
                                            </li>
                                        </ul>
                                        <a href="#" class="custom-icon bi-bookmark ms-auto"></a>
                                    </div>
                                    <div class="section-overlay"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section-padding section-bg" id="section_3">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center mb-5">
                            <h2>Global Leaderboard</h2>
                            <p>See who's making the biggest impact</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="leaderboard-card">
                                <h5><i class="bi-trophy-fill text-warning"></i> Weekly Leaders</h5>
                                <hr>
                                <?php
                                // Fetch top 5 users this week
                                $weeklyLeaders = $userController->getAllUsers();
                                usort($weeklyLeaders, function($a, $b) {
                                    return $b['total_points'] - $a['total_points'];
                                });
                                $weeklyLeaders = array_slice($weeklyLeaders, 0, 5);
                                
                                $rank = 1;
                                foreach ($weeklyLeaders as $leader):
                                ?>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-primary me-3">#<?php echo $rank++; ?></span>
                                    <div class="flex-grow-1">
                                        <strong><?php echo htmlspecialchars($leader['username']); ?></strong>
                                        <br><small class="text-muted"><?php echo $leader['total_points']; ?> points</small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="leaderboard-card">
                                <h5><i class="bi-globe text-primary"></i> Global Ranking</h5>
                                <hr>
                                <?php
                                $globalLeaders = array_slice($weeklyLeaders, 0, 5);
                                $rank = 1;
                                foreach ($globalLeaders as $leader):
                                ?>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-success me-3">#<?php echo $rank++; ?></span>
                                    <div class="flex-grow-1">
                                        <strong><?php echo htmlspecialchars($leader['username']); ?></strong>
                                        <br><small class="text-muted"><?php echo $leader['country'] ?? 'Global'; ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-12 mb-4">
                            <div class="leaderboard-card">
                                <h5><i class="bi-people-fill text-success"></i> Community Leaders</h5>
                                <hr>
                                <?php
                                $communityLeaders = array_filter($weeklyLeaders, function($user) {
                                    return $user['role'] === 'community';
                                });
                                $rank = 1;
                                foreach (array_slice($communityLeaders, 0, 5) as $leader):
                                ?>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-info me-3">#<?php echo $rank++; ?></span>
                                    <div class="flex-grow-1">
                                        <strong><?php echo htmlspecialchars($leader['username']); ?></strong>
                                        <br><small class="text-muted"><?php echo $leader['total_points']; ?> points</small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <?php if ($isLoggedIn): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <strong>Your Rank:</strong> Keep taking actions to climb the leaderboard! 
                                You're currently at <strong><?php echo $currentUser->getCurrentLevel(); ?> level</strong> 
                                with <strong><?php echo $currentUser->getTotalPoints(); ?> points</strong>.
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </section>



            <section class="explore-section section-padding" id="section_2">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="mb-4">Browse Sustainable Actions</h2>
                        </div>
                    </div>
                </div>

                <div class="container-fluid">
                    <div class="row">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="energy-tab" data-bs-toggle="tab" data-bs-target="#energy-tab-pane" type="button" role="tab" aria-controls="energy-tab-pane" aria-selected="true">Energy</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="transport-tab" data-bs-toggle="tab" data-bs-target="#transport-tab-pane" type="button" role="tab" aria-controls="transport-tab-pane" aria-selected="false">Transport</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="waste-tab" data-bs-toggle="tab" data-bs-target="#waste-tab-pane" type="button" role="tab" aria-controls="waste-tab-pane" aria-selected="false">Waste</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="water-tab" data-bs-toggle="tab" data-bs-target="#water-tab-pane" type="button" role="tab" aria-controls="water-tab-pane" aria-selected="false">Water</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="food-tab" data-bs-toggle="tab" data-bs-target="#food-tab-pane" type="button" role="tab" aria-controls="food-tab-pane" aria-selected="false">Food</button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="tab-content" id="myTabContent">
                                <!-- ENERGY TAB -->
                                <div class="tab-pane fade show active" id="energy-tab-pane" role="tabpanel" aria-labelledby="energy-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">LED Light Switch</h5>
                                                            <p class="mb-0">Replace incandescent bulbs with energy-efficient LEDs</p>
                                                        </div>
                                                        <span class="badge bg-design rounded-pill ms-auto">25</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-7">SDG 7</span>
                                                        <span class="sdg-badge sdg-color-13">SDG 13</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="LED lighting">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Solar Panel Installation</h5>
                                                            <p class="mb-0">Generate clean energy from sunlight</p>
                                                        </div>
                                                        <span class="badge bg-design rounded-pill ms-auto">75</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-7">SDG 7</span>
                                                        <span class="sdg-badge sdg-color-13">SDG 13</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Solar panels">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Smart Thermostat</h5>
                                                            <p class="mb-0">Optimize heating and cooling for energy savings</p>
                                                        </div>
                                                        <span class="badge bg-design rounded-pill ms-auto">40</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-7">SDG 7</span>
                                                        <span class="sdg-badge sdg-color-9">SDG 9</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Smart home technology">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- TRANSPORT TAB -->
                                <div class="tab-pane fade" id="transport-tab-pane" role="tabpanel" aria-labelledby="transport-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Bike to Work</h5>
                                                            <p class="mb-0">Reduce emissions with active transportation</p>
                                                        </div>
                                                        <span class="badge bg-advertising rounded-pill ms-auto">30</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-3">SDG 3</span>
                                                        <span class="sdg-badge sdg-color-11">SDG 11</span>
                                                        <span class="sdg-badge sdg-color-13">SDG 13</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1511994298241-608e28f14fde?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Cycling to work">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Public Transport</h5>
                                                            <p class="mb-0">Choose shared mobility options</p>
                                                        </div>
                                                        <span class="badge bg-advertising rounded-pill ms-auto">20</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-11">SDG 11</span>
                                                        <span class="sdg-badge sdg-color-13">SDG 13</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Public transportation">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Electric Vehicle</h5>
                                                            <p class="mb-0">Switch to zero-emission transportation</p>
                                                        </div>
                                                        <span class="badge bg-advertising rounded-pill ms-auto">50</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-7">SDG 7</span>
                                                        <span class="sdg-badge sdg-color-9">SDG 9</span>
                                                        <span class="sdg-badge sdg-color-13">SDG 13</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1593941707882-a5bba5331b2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Electric vehicle charging">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- WASTE TAB -->
                                <div class="tab-pane fade" id="waste-tab-pane" role="tabpanel" aria-labelledby="waste-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Composting</h5>
                                                            <p class="mb-0">Turn food waste into nutrient-rich soil</p>
                                                        </div>
                                                        <span class="badge bg-finance rounded-pill ms-auto">30</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-2">SDG 2</span>
                                                        <span class="sdg-badge sdg-color-12">SDG 12</span>
                                                        <span class="sdg-badge sdg-color-15">SDG 15</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1589923188651-268a75d5bf04?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Composting bin">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-12">
                                            <div class="custom-block custom-block-overlay">
                                                <div class="d-flex flex-column h-100">
                                                    <img src="https://images.unsplash.com/photo-1587334984005-54f5d7c57b7c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="hero-image img-fluid" alt="Recycling center">

                                                    <div class="custom-block-overlay-text d-flex">
                                                        <div>
                                                            <h5 class="text-white mb-2">Recycling Program</h5>
                                                            <p class="text-white">Implement comprehensive recycling at home or work to reduce landfill waste</p>
                                                            <a href="topics-detail.html" class="btn custom-btn mt-2 mt-lg-3">Learn More</a>
                                                        </div>
                                                        <span class="badge bg-finance rounded-pill ms-auto">25</span>
                                                    </div>

                                                    <div class="social-share d-flex">
                                                        <p class="text-white me-4">Share:</p>
                                                        <ul class="social-icon">
                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-twitter"></a>
                                                            </li>
                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-facebook"></a>
                                                            </li>
                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-pinterest"></a>
                                                            </li>
                                                        </ul>
                                                        <a href="#" class="custom-icon bi-bookmark ms-auto"></a>
                                                    </div>
                                                    <div class="section-overlay"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- WATER TAB -->
                                <div class="tab-pane fade" id="water-tab-pane" role="tabpanel" aria-labelledby="water-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Rainwater Harvesting</h5>
                                                            <p class="mb-0">Collect and use rainwater for non-potable purposes</p>
                                                        </div>
                                                        <span class="badge bg-music rounded-pill ms-auto">45</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-6">SDG 6</span>
                                                        <span class="sdg-badge sdg-color-12">SDG 12</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1618485167757-b616690b55e7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Rainwater collection system">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Low-Flow Fixtures</h5>
                                                            <p class="mb-0">Install water-saving showerheads and faucets</p>
                                                        </div>
                                                        <span class="badge bg-music rounded-pill ms-auto">25</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-6">SDG 6</span>
                                                        <span class="sdg-badge sdg-color-12">SDG 12</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1584622658575-ec0f75db8aaa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Water-efficient fixtures">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Greywater System</h5>
                                                            <p class="mb-0">Reuse water from sinks and showers for irrigation</p>
                                                        </div>
                                                        <span class="badge bg-music rounded-pill ms-auto">60</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-6">SDG 6</span>
                                                        <span class="sdg-badge sdg-color-12">SDG 12</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1559028012-481c04fa702d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Water recycling system">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- FOOD TAB -->
                                <div class="tab-pane fade" id="food-tab-pane" role="tabpanel" aria-labelledby="food-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Local & Seasonal</h5>
                                                            <p class="mb-0">Choose locally grown, seasonal produce</p>
                                                        </div>
                                                        <span class="badge bg-education rounded-pill ms-auto">20</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-2">SDG 2</span>
                                                        <span class="sdg-badge sdg-color-12">SDG 12</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Local farmers market">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-12">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Plant-Based Meals</h5>
                                                            <p class="mb-0">Reduce meat consumption for lower carbon footprint</p>
                                                        </div>
                                                        <span class="badge bg-education rounded-pill ms-auto">35</span>
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="sdg-badge sdg-color-2">SDG 2</span>
                                                        <span class="sdg-badge sdg-color-3">SDG 3</span>
                                                        <span class="sdg-badge sdg-color-13">SDG 13</span>
                                                    </div>
                                                    <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="custom-block-image img-fluid" alt="Plant-based food">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- HOW IT WORKS SECTION -->
            <section class="timeline-section section-padding" id="section_3">
                <div class="section-overlay"></div>
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="text-white mb-4">How does SDG Tracker work?</h2>
                        </div>
                        <div class="col-lg-10 col-12 mx-auto">
                            <div class="timeline-container">
                                <ul class="vertical-scrollable-timeline" id="vertical-scrollable-timeline">
                                    <div class="list-progress">
                                        <div class="inner"></div>
                                    </div>
                                    <li>
                                        <h4 class="text-white mb-3">Track your sustainable actions</h4>
                                        <p class="text-white">Log your daily eco-friendly activities like cycling, recycling, or energy saving. Our system automatically calculates your environmental impact.</p>
                                        <div class="icon-holder">
                                          <i class="bi-plus-circle"></i>
                                        </div>
                                    </li>
                                    
                                    <li>
                                        <h4 class="text-white mb-3">Earn points & badges</h4>
                                        <p class="text-white">Gamify your sustainability journey! Earn points for every action and unlock achievement badges as you reach milestones in your eco-journey.</p>
                                        <div class="icon-holder">
                                          <i class="bi-award"></i>
                                        </div>
                                    </li>

                                    <li>
                                        <h4 class="text-white mb-3">See your impact & join challenges</h4>
                                        <p class="text-white">Visualize your contribution to the UN Sustainable Development Goals. Join community challenges and compete on leaderboards to amplify your impact.</p>
                                        <div class="icon-holder">
                                          <i class="bi-graph-up"></i>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-12 text-center mt-5">
                            <p class="text-white">
                                Ready to start your sustainability journey?
                                <a href="#" class="btn custom-btn custom-border-btn ms-3">Sign Up Now</a>
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FAQ SECTION -->
            <section class="faq-section section-padding" id="section_4">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <h2 class="mb-4">Frequently Asked Questions</h2>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-lg-5 col-12">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" class="img-fluid" alt="Sustainability analytics and data">
                        </div>
                        <div class="col-lg-6 col-12 m-auto">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        What is SDG Tracker?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            SDG Tracker is a platform that helps individuals, businesses, and communities track their sustainability actions and measure their contribution to the UN Sustainable Development Goals. <strong>It turns everyday eco-friendly choices into measurable impact.</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        How are impact points calculated?
                                    </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Points are calculated based on scientific data about the environmental impact of each action. For example, cycling instead of driving earns points based on CO₂ emissions avoided. Each action is mapped to relevant SDGs to show your contribution to global goals.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Is SDG Tracker free to use?
                                    </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Yes, the basic version of SDG Tracker is completely free for individual users. We offer premium features for businesses and organizations that need advanced reporting and team management capabilities.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CONTACT SECTION -->
            <section class="contact-section section-padding section-bg" id="section_5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-12 text-center">
                            <h2 class="mb-5">Get in touch</h2>
                        </div>
                        <div class="col-lg-5 col-12 mb-4 mb-lg-0">
                            <iframe class="google-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3023.9503398796587!2d-73.99104868458916!3d40.740037379329105!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a3c1dc303b%3A0x9d9298775cae385f!2sUnited%20Nations%20Headquarters!5e0!3m2!1sen!2sus!4v1648687813405!5m2!1sen!2sus" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg- mb-md-0 ms-auto">
                            <h4 class="mb-3">Head office</h4>
                            <p>United Nations Plaza, New York, NY 10017, United States</p>
                            <hr>
                            <p class="d-flex align-items-center mb-1">
                                <span class="me-2">Phone</span>
                                <a href="tel: 305-240-9671" class="site-footer-link">
                                    +1 (212) 963-1234
                                </a>
                            </p>
                            <p class="d-flex align-items-center">
                                <span class="me-2">Email</span>
                                <a href="mailto:info@company.com" class="site-footer-link">
                                    contact@sdgtracker.org
                                </a>
                            </p>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12 mx-auto">
                            <h4 class="mb-3">European office</h4>
                            <p>Palais des Nations, 1211 Geneva, Switzerland</p>
                            <hr>
                            <p class="d-flex align-items-center mb-1">
                                <span class="me-2">Phone</span>
                                <a href="tel: 110-220-3400" class="site-footer-link">
                                    +41 22 917 12 34
                                </a>
                            </p>
                            <p class="d-flex align-items-center">
                                <span class="me-2">Email</span>
                                <a href="mailto:info@company.com" class="site-footer-link">
                                    europe@sdgtracker.org
                                </a>
                            </p>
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
                                <a href="#" class="site-footer-link">Home</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">How it works</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">FAQs</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                        <h6 class="site-footer-title mb-3">Information</h6>
                        <p class="text-white d-flex mb-1">
                            <a href="tel: 305-240-9671" class="site-footer-link">
                                +1 (212) 963-1234
                            </a>
                        </p>
                        <p class="text-white d-flex">
                            <a href="mailto:info@company.com" class="site-footer-link">
                                contact@sdgtracker.org
                            </a>
                        </p>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            English</button>
                            <ul class="dropdown-menu">
                                <li><button class="dropdown-item" type="button">Spanish</button></li>
                                <li><button class="dropdown-item" type="button">French</button></li>
                                <li><button class="dropdown-item" type="button">German</button></li>
                            </ul>
                        </div>
                        <p class="copyright-text mt-lg-5 mt-4">Copyright &copy; SDG Tracker 2024
                        <br><br>Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a></p>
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
    </body>
</html>