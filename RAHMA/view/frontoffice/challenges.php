<?php
session_start();
require_once __DIR__ . '/../../controller/CommunityChallengeController.php';
require_once __DIR__ . '/../../controller/CommunityController.php';

$challengeController = new CommunityChallengeController();
$communityController = new CommunityController();

// Get all active challenges across all communities
$allChallenges = [];
$communities = $communityController->getAllCommunities();

foreach ($communities as $community) {
    $challenges = $challengeController->getCommunityChallenges($community->getId(), true);
    foreach ($challenges as $challenge) {
        // Convert Challenge object to array for easier handling
        $challengeArray = [
            'id' => $challenge->getId(),
            'title' => $challenge->getTitle(),
            'description' => $challenge->getDescription(),
            'target_type' => $challenge->getTargetType(),
            'target_value' => $challenge->getTargetValue(),
            'current_value' => $challenge->getCurrentValue(),
            'start_date' => $challenge->getStartDate(),
            'end_date' => $challenge->getEndDate(),
            'is_active' => $challenge->getIsActive(),
            'community_name' => $community->getName(),
            'community_id' => $community->getId()
        ];
        $allChallenges[] = $challengeArray;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SDG Tracker - Challenges</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link href="css/templatemo-topic-listing.css" rel="stylesheet">
    <style>
        .challenge-card {
            transition: transform 0.3s ease;
            border-left: 4px solid #007bff;
        }
        .challenge-card:hover {
            transform: translateY(-5px);
        }
        .progress {
            height: 20px;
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
                            <a class="nav-link" href="map.php">Impact Map</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="challenges.php">Challenges</a>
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
                        <h1 class="text-white text-center">Community Challenges</h1>
                        <h6 class="text-center">Join challenges and compete with communities to make a bigger impact</h6>
                    </div>
                </div>
            </div>
        </section>

        <section class="explore-section section-padding" id="section_2">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <h2 class="mb-4">Active Challenges</h2>
                        <p class="mb-5">Participate in these challenges to earn points and help communities achieve their goals</p>
                    </div>
                </div>

                <div class="row">
                    <?php if (!empty($allChallenges)): ?>
                        <?php foreach ($allChallenges as $challenge): ?>
                            <?php
                            $progress = ($challenge['current_value'] / $challenge['target_value']) * 100;
                            $days_left = ceil((strtotime($challenge['end_date']) - time()) / (60 * 60 * 24));
                            ?>
                            <div class="col-lg-4 col-md-6 col-12 mb-4">
                                <div class="custom-block bg-white shadow-lg challenge-card">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge bg-<?php echo $days_left > 7 ? 'success' : ($days_left > 0 ? 'warning' : 'secondary'); ?>">
                                            <?php echo $days_left > 0 ? $days_left . ' days left' : 'Ended'; ?>
                                        </span>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($challenge['community_name']); ?></span>
                                    </div>
                                    
                                    <h5 class="mb-2"><?php echo htmlspecialchars($challenge['title']); ?></h5>
                                    <p class="mb-3"><?php echo htmlspecialchars($challenge['description']); ?></p>
                                    
                                    <div class="progress mb-2">
                                        <div class="progress-bar <?php echo $progress >= 100 ? 'bg-success' : 'bg-primary'; ?>" 
                                             style="width: <?php echo min($progress, 100); ?>%">
                                            <?php echo round(min($progress, 100)); ?>%
                                        </div>
                                    </div>
                                    
                                    <div class="challenge-stats d-flex justify-content-between text-sm text-muted mb-3">
                                        <span>
                                            <?php echo $challenge['current_value']; ?>/<?php echo $challenge['target_value']; ?> 
                                            <?php echo str_replace('_', ' ', $challenge['target_type']); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            Ends: <?php echo date('M j, Y', strtotime($challenge['end_date'])); ?>
                                        </small>
                                        <a href="community-detail.php?id=<?php echo $challenge['community_id']; ?>" 
                                           class="btn custom-btn btn-sm">View Community</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center">
                            <div class="custom-block bg-white shadow-lg p-5">
                                <i class="bi-trophy fs-1 text-muted mb-3 d-block"></i>
                                <h4>No Active Challenges</h4>
                                <p class="mb-4">Check back later for new challenges or join a community to create one!</p>
                                <a href="communities.php" class="btn custom-btn">Browse Communities</a>
                            </div>
                        </div>
                    <?php endif; ?>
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
                            <a href="index.php" class="site-footer-link">Home</a>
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

    <!-- JAVASCRIPT FILES -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/click-scroll.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>