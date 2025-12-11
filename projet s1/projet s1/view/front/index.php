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
        <meta name="description" content="Sustainable Development Goals Platform">
        <meta name="author" content="">
        <title>SDG Action Platform</title>

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">
        <link href="css/templatemo-topic-listing.css" rel="stylesheet">
        
        <style>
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
                        <i class="bi-back"></i>
                        <span>SDG Action</span>
                    </a>

                    <div class="d-lg-none ms-auto me-4">
                        <?php if ($isLoggedIn): ?>
                            <a href="login.php" class="navbar-icon bi-person smoothscroll"></a>
                        <?php else: ?>
                            <a href="login.php" class="navbar-icon bi-person smoothscroll"></a>
                        <?php endif; ?>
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
                                <a class="nav-link click-scroll" href="#section_2">Browse Topics</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_3">Leaderboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_4">Challenges</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_5">Contact</a>
                            </li>

                            <?php if ($isLoggedIn): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?php echo htmlspecialchars($currentUser->getUsername()); ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                                    <li><a class="dropdown-item" href="login.php">My Profile</a></li>
                                    <li><a class="dropdown-item" href="my-badges.php">My Badges</a></li>
                                    <li><a class="dropdown-item" href="my-actions.php">My Actions</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                                </ul>
                            </li>
                            <?php endif; ?>
                        </ul>

                        <div class="d-none d-lg-block">
                            <?php if ($isLoggedIn): ?>
                                <a href="login.php" class="navbar-icon bi-person smoothscroll"></a>
                            <?php else: ?>
                                <a href="login.php" class="navbar-icon bi-person smoothscroll"></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </nav>
            
            <!-- Hero Section -->
            <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-12 mx-auto">
                            <h1 class="text-white text-center">Take Action. Earn Rewards. Change the World</h1>
                            <h6 class="text-center">Join the global movement for sustainable development</h6>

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

            <!-- Browse Topics Section -->
            <section class="explore-section section-padding" id="section_2">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="mb-4">Browse SDG Topics</h2>
                            <p class="mb-5">Explore sustainable development goals and take action</p>
                        </div>
                    </div>
                </div>

                <div class="container-fluid">
                    <div class="row">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="environment-tab" data-bs-toggle="tab" 
                                        data-bs-target="#environment-tab-pane" type="button" role="tab">
                                    Environment
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="social-tab" data-bs-toggle="tab" 
                                        data-bs-target="#social-tab-pane" type="button" role="tab">
                                    Social Impact
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="economic-tab" data-bs-toggle="tab" 
                                        data-bs-target="#economic-tab-pane" type="button" role="tab">
                                    Economic
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="community-tab" data-bs-toggle="tab" 
                                        data-bs-target="#community-tab-pane" type="button" role="tab">
                                    Community
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Leaderboard Section -->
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

            <!-- Challenges Section -->
            <section class="section-padding" id="section_4">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center mb-5">
                            <h2>Active Challenges</h2>
                            <p>Complete challenges to earn bonus points and exclusive badges</p>
                        </div>
                    </div>

                    <div class="row">
                        <?php
                        $challengeController = new ChallengeController();
                        $challenges = $challengeController->getAllChallenges();
                        foreach ($challenges as $challenge):
                            if ($challenge['is_active']):
                        ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="custom-block">
                                <h5><?php echo htmlspecialchars($challenge['title']); ?></h5>
                                <p><?php echo htmlspecialchars($challenge['description']); ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        Ends: <?php echo date('M d, Y', strtotime($challenge['end_date'])); ?>
                                    </small>
                                    <span class="badge bg-success">
                                        <?php echo $challenge['reward_points']; ?> pts
                                    </span>
                                </div>
                                <?php if ($isLoggedIn): ?>
                                <a href="challenge-details.php?id=<?php echo $challenge['id']; ?>" 
                                   class="btn btn-primary btn-sm mt-3 w-100">
                                    Join Challenge
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
            </section>

            <!-- Contact Section -->
            <section class="contact-section section-padding section-bg" id="section_5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-12 mx-auto">
                            <h2 class="text-center mb-4">Get In Touch</h2>
                            <p class="text-center mb-5">Have questions? We'd love to hear from you.</p>
                            
                            <form action="contact.php" method="post" class="custom-form">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="site-footer section-padding">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-12 mb-4 pb-2">
                            <a class="navbar-brand mb-2" href="index.php">
                                <i class="bi-back"></i>
                                <span>SDG Action</span>
                            </a>
                            <p class="text-white">Making the world better, one action at a time.</p>
                        </div>

                        <div class="col-lg-3 col-md-4 col-6">
                            <h6 class="site-footer-title mb-3">Quick Links</h6>
                            <ul class="site-footer-links">
                                <li><a href="#section_1" class="site-footer-link">Home</a></li>
                                <li><a href="#section_2" class="site-footer-link">Topics</a></li>
                                <li><a href="#section_3" class="site-footer-link">Leaderboard</a></li>
                                <li><a href="#section_4" class="site-footer-link">Challenges</a></li>
                            </ul>
                        </div>

                        <div class="col-lg-3 col-md-4 col-6">
                            <h6 class="site-footer-title mb-3">Account</h6>
                            <ul class="site-footer-links">
                                <?php if ($isLoggedIn): ?>
                                <li><a href="login.php" class="site-footer-link">My Profile</a></li>
                                <li><a href="my-badges.php" class="site-footer-link">My Badges</a></li>
                                <li><a href="logout.php" class="site-footer-link">Logout</a></li>
                                <?php else: ?>
                                <li><a href="register.php" class="site-footer-link">Register</a></li>
                                <li><a href="login.php" class="site-footer-link">Login</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>

                        <div class="col-lg-3 col-md-4 col-12">
                            <h6 class="site-footer-title mb-3">Contact</h6>
                            <p class="text-white d-flex mb-1">
                                <a href="tel:305-240-9671" class="site-footer-link">305-240-9671</a>
                            </p>
                            <p class="text-white d-flex">
                                <a href="mailto:info@sdgaction.com" class="site-footer-link">info@sdgaction.com</a>
                            </p>
                            
                            <div class="social-icon mt-3">
                                <a href="#" class="social-icon-link bi-twitter me-2"></a>
                                <a href="#" class="social-icon-link bi-facebook me-2"></a>
                                <a href="#" class="social-icon-link bi-instagram"></a>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-12 text-center">
                            <p class="copyright-text">
                                Copyright © 2025 SDG Action Platform. All rights reserved.
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </main>

        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/click-scroll.js"></script>
        <script src="js/custom.js"></script>
    </body>
</html>