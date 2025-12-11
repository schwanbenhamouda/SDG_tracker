<?php
session_start();
// Include necessary controllers
require_once __DIR__ . '/../../controller/CommunityController.php';
require_once __DIR__ . '/../../controller/CommunityMemberController.php';
require_once __DIR__ . '/../../controller/CommunityChallengeController.php';
require_once __DIR__ . '/../../controller/CommunityPostController.php';
require_once __DIR__ . '/../../model/CommunityPost.php';
require_once __DIR__ . '/../../model/CommunityMember.php';

// Get community ID from URL
$community_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$community_id) {
    header("Location: communities.php");
    exit();
}

$communityController = new CommunityController();
$memberController = new CommunityMemberController();
$challengeController = new CommunityChallengeController();
$postController = new CommunityPostController();

// Get community details
$community = $communityController->getCommunityById($community_id);
if (!$community) {
    header("Location: communities.php");
    exit();
}

// Get community members
$members = $memberController->getCommunityMembers($community_id);

// Get community challenges
$challenges = $challengeController->getCommunityChallenges($community_id);

// Get community posts
$posts = $postController->getCommunityPosts($community_id);

// Handle form submissions
if ($_POST) {
    if (isset($_POST['create_post'])) {
        $post = new CommunityPost(
            null,
            $community_id,
            $_SESSION['user_id'] ?? 1,
            $_POST['title'],
            $_POST['content']
        );
        $result = $postController->createPost($post);
        if ($result) {
            header("Location: community-detail.php?id=" . $community_id);
            exit();
        }
    }
    
    if (isset($_POST['leave_community'])) {
        $result = $memberController->leaveCommunity($_SESSION['user_id'] ?? 1, $community_id);
        if ($result) {
            header("Location: communities.php");
            exit();
        }
    }
    
    if (isset($_POST['join_community'])) {
        $member = new CommunityMember(
            null,
            $_SESSION['user_id'] ?? 1,
            $community_id,
            'member'
        );
        $result = $memberController->joinCommunity($member);
        if ($result) {
            header("Location: community-detail.php?id=" . $community_id);
            exit();
        }
    }
    
    if (isset($_POST['delete_post'])) {
        $result = $postController->deletePost($_POST['post_id']);
        if ($result) {
            header("Location: community-detail.php?id=" . $community_id);
            exit();
        }
    }
}

// Check if current user is a member
$is_member = $memberController->isMember($_SESSION['user_id'] ?? 1, $community_id);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>SDG Tracker - <?php echo htmlspecialchars($community->getName()); ?></title>

    <!-- CSS FILES -->        
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link href="css/templatemo-topic-listing.css" rel="stylesheet">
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

        <!-- Hero Section -->
        <!-- Hero Section -->
<section class="hero-section d-flex justify-content-center align-items-center" id="section_1;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-12 mx-auto text-center">
                <h1 class="text-white mb-3"><?php echo htmlspecialchars($community->getName()); ?></h1>
                <p class="text-white mb-4"><?php echo htmlspecialchars($community->getDescription()); ?></p>
                <?php if ($is_member): ?>
                    <span class="badge bg-light text-success fs-6 px-3 py-2">
                        <i class="bi-check-circle me-2"></i>Member
                    </span>
                <?php else: ?>
                    <form method="POST" class="d-inline">
                        <button type="submit" name="join_community" class="btn custom-btn">
                            <i class="bi-people me-2"></i>Join Community
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

        <!-- Community Content -->
        <section class="explore-section section-padding" id="section_2">
            <div class="container">
                <div class="row">
                    <!-- Main Content -->
                    <div class="col-lg-8 col-12">
<!-- Compact Challenges Section -->

</div>
    <?php if (!empty($challenges)): ?>
        <div class="row">
            <?php foreach ($challenges as $challenge): ?>
                <?php
                if (is_object($challenge)) {
                    $title = $challenge->getTitle();
                    $description = $challenge->getDescription();
                    $target_value = $challenge->getTargetValue();
                    $current_value = $challenge->getCurrentValue();
                    $end_date = $challenge->getEndDate();
                    $is_active = $challenge->getIsActive();
                } else {
                    $title = $challenge['title'];
                    $description = $challenge['description'];
                    $target_value = $challenge['target_value'];
                    $current_value = $challenge['current_value'];
                    $end_date = $challenge['end_date'];
                    $is_active = $challenge['is_active'];
                }
                
                $progress = $target_value > 0 ? ($current_value / $target_value) * 100 : 0;
                $progress_class = $progress >= 75 ? 'bg-success' : ($progress >= 50 ? 'bg-warning' : 'bg-info');
                $days_remaining = max(0, floor((strtotime($end_date) - time()) / (60 * 60 * 24)));
                ?>
                
                <div class="col-lg-6 col-md-6 col-12 mb-4">
                    <div class="custom-block bg-white shadow-lg h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <h5 class="mb-2 text-primary"><?php echo htmlspecialchars($title); ?></h5>
                                <span class="badge bg-<?php echo $is_active ? 'success' : 'secondary'; ?>">
                                    <?php echo $is_active ? 'Active' : 'Completed'; ?>
                                </span>
                                <?php if ($is_active && $days_remaining <= 7): ?>
                                    <span class="badge bg-danger ms-1">Ending Soon</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-end">
                                <small class="text-muted d-block">Progress</small>
                                <strong class="text-primary"><?php echo round($progress); ?>%</strong>
                            </div>
                        </div>
                        
                        <p class="text-muted mb-3"><?php echo htmlspecialchars($description); ?></p>
                        
                        <!-- Progress Bar -->
                        <div class="progress mb-3" style="height: 10px; border-radius: 5px;">
                            <div class="progress-bar <?php echo $progress_class; ?>" 
                                 style="width: <?php echo $progress; ?>%; border-radius: 5px;"
                                 role="progressbar">
                            </div>
                        </div>
                        
                        <!-- Stats -->
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <div class="border-end">
                                    <small class="text-muted d-block">Current</small>
                                    <strong class="text-dark"><?php echo number_format($current_value); ?></strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border-end">
                                    <small class="text-muted d-block">Target</small>
                                    <strong class="text-dark"><?php echo number_format($target_value); ?></strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block">Remaining</small>
                                <strong class="text-dark"><?php echo number_format($target_value - $current_value); ?></strong>
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <small class="text-muted">
                                <i class="bi-clock me-1"></i>
                                <?php if ($is_active): ?>
                                    <?php echo $days_remaining; ?> days left
                                <?php else: ?>
                                    Completed
                                <?php endif; ?>
                            </small>
                            <small class="text-muted">
                                Ends: <?php echo date('M j, Y', strtotime($end_date)); ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi-flag display-4 text-muted mb-3"></i>
            <h5 class="text-muted mb-3">No Challenges Yet</h5>
            <p class="text-muted mb-4">Be the first to create a challenge and inspire your community!</p>
            <?php if ($is_member): ?>
                <a href="create-challenge.php?community_id=<?php echo $community_id; ?>" class="btn custom-btn">
                    <i class="bi-plus-circle me-2"></i>Create First Challenge
                </a>
            <?php else: ?>
                <p class="text-muted">Join the community to create challenges</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

                        <!-- Posts Section -->
                        <div class="custom-block bg-white shadow-lg">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="mb-0">Community Discussions</h4>
                            </div>

                            <?php if ($is_member): ?>
                                <form method="POST" class="custom-block bg-white shadow-lg mb-4 p-4">
                                    <div class="mb-3">
                                        <input type="text" name="title" class="form-control" placeholder="Post title (optional)" style="border: 1px solid #e2e8f0;">
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="content" class="form-control" rows="3" placeholder="Share your thoughts with the community..." required style="border: 1px solid #e2e8f0;"></textarea>
                                    </div>
                                    <button type="submit" name="create_post" class="btn custom-btn">
                                        <i class="bi-send me-2"></i>Post Message
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if (!empty($posts)): ?>
                                <?php foreach ($posts as $post): ?>
                                    <div class="custom-block bg-white shadow-lg mb-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="d-flex align-items-center">
                                                <i class="bi-person-circle me-2 text-muted" style="font-size: 1.5rem;"></i>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($post['username']); ?></strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        <?php echo date('M j, Y g:i A', strtotime($post['created_at'])); ?>
                                                    </small>
                                                </div>
                                            </div>
                                            <?php if ($is_member && $post['user_id'] == ($_SESSION['user_id'] ?? 1)): ?>
                                                <form method="POST" class="ms-auto">
                                                    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                                    <button type="submit" name="delete_post" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <?php if ($post['title']): ?>
                                            <h6 class="mb-3 text-primary"><?php echo htmlspecialchars($post['title']); ?></h6>
                                        <?php endif; ?>
                                        
                                        <p class="mb-0"><?php echo htmlspecialchars($post['content']); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi-chat-dots display-4 text-muted mb-3"></i>
                                    <p class="text-muted">No discussions yet. Start the conversation!</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Sidebar -->
<!-- Sidebar -->
<!-- Sidebar -->
<div class="col-lg-4 col-12 mx-auto">
    <!-- Members -->
    <div class="custom-block bg-white shadow-lg mb-5">
        <div class="d-flex justify-content-center align-items-center mb-4">
            <h4 class="mb-0 me-3">Community Members</h4>
            <span class="badge bg-primary rounded-pill"><?php echo count($members); ?></span>
        </div>
        
        <?php foreach (array_slice($members, 0, 8) as $member): ?>
            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                <i class="bi-person-circle me-3 text-muted" style="font-size: 1.5rem;"></i>
                <div class="flex-grow-1">
                    <strong class="d-block"><?php echo htmlspecialchars($member['username']); ?></strong>
                    <small class="text-muted">
                        <i class="bi-star-fill text-warning me-1"></i><?php echo $member['total_points']; ?> points
                    </small>
                </div>
                <span class="badge bg-<?php echo $member['role'] === 'admin' ? 'danger' : 'secondary'; ?>">
                    <?php echo ucfirst($member['role']); ?>
                </span>
            </div>
        <?php endforeach; ?>
        
        <?php if (count($members) > 8): ?>
            <div class="text-center mt-3">
                <small class="text-muted">+<?php echo count($members) - 8; ?> more members</small>
            </div>
        <?php endif; ?>
    </div>

    <!-- Community Info -->
    <div class="custom-block bg-white shadow-lg">
        <h4 class="mb-4 text-center">Community Information</h4>
        
        <div class="d-flex align-items-center mb-3">
            <i class="bi-tag-fill text-primary me-3"></i>
            <div>
                <strong>Type</strong>
                <p class="mb-0 text-muted"><?php echo ucfirst($community->getType()); ?></p>
            </div>
        </div>
        
        <div class="d-flex align-items-center mb-3">
            <i class="bi-geo-alt-fill text-primary me-3"></i>
            <div>
                <strong>Location</strong>
                <p class="mb-0 text-muted"><?php echo htmlspecialchars($community->getCity()); ?>, <?php echo htmlspecialchars($community->getCountry()); ?></p>
            </div>
        </div>
        
        <div class="d-flex align-items-center mb-3">
            <i class="bi-trophy-fill text-primary me-3"></i>
            <div>
                <strong>Total Points</strong>
                <p class="mb-0 text-muted"><?php echo number_format($community->getTotalPoints()); ?> points</p>
            </div>
        </div>
        
        <div class="d-flex align-items-center mb-3">
            <i class="bi-people-fill text-primary me-3"></i>
            <div>
                <strong>Members</strong>
                <p class="mb-0 text-muted"><?php echo $community->getTotalMembers(); ?> members</p>
            </div>
        </div>
        
        <?php if ($is_member): ?>
            <div class="mt-4 pt-3 border-top">
                <form method="POST">
                    <button type="submit" name="leave_community" class="btn btn-outline-danger w-100" 
                            onclick="return confirm('Are you sure you want to leave this community?')">
                        <i class="bi-box-arrow-right me-2"></i>Leave Community
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
        </section>
    </main>

    <!-- Footer -->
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

</body>
</html>