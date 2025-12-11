<?php
// Start session and include necessary files
session_start();

// Use absolute paths to avoid issues
require_once __DIR__ . '/../../controller/CommunityController.php';

$communityController = new CommunityController();
$featuredCommunities = $communityController->getAllCommunities();
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>SDG Tracker - Home</title>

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

        <div class="d-lg-none ms-auto me-4">
            <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-lg-5 me-lg-auto">
                <li class="nav-item">
                    <a class="nav-link click-scroll" href="../../../../SDG Tracker/View/FrontOffice/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link click-scroll" href="communities.php">Communities</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link click-scroll" href="map.php">Impact Map</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link click-scroll" href="challenges.php">Challenges</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link click-scroll" href="profile.php">My Profile</a>
                </li>
            </ul>

            <div class="d-none d-lg-block">
                <a href="profile.php" class="navbar-icon bi-person smoothscroll"></a>
            </div>

            
        </div>
    </div>
</nav>
            
            <!-- Rest of your existing index content -->
            <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-12 mx-auto">
                            <h1 class="text-white text-center">Discover. Learn. Enjoy</h1>
                            <h6 class="text-center">platform for creatives around the world</h6>
                            <form method="get" class="custom-form mt-4 pt-2 mb-lg-0 mb-5" role="search">
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bi-search" id="basic-addon1"></span>
                                    <input name="keyword" type="search" class="form-control" id="keyword" placeholder="Design, Code, Marketing, Finance ..." aria-label="Search">
                                    <button type="submit" class="form-control">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Updated Featured Section with PHP -->
            <section class="featured-section">
                <div class="container">
                    <div class="row justify-content-center">
                        <?php if (!empty($featuredCommunities)): ?>
                            <?php foreach (array_slice($featuredCommunities, 0, 2) as $community): ?>
                                <div class="col-lg-6 col-12 mb-4 mb-lg-0">
                                    <div class="custom-block bg-white shadow-lg">
                                        <a href="community-detail.php?id=<?php echo $community->getId(); ?>">
                                            <div class="d-flex">
                                                <div>
                                                    <h5 class="mb-2"><?php echo htmlspecialchars($community->getName()); ?></h5>
                                                    <p class="mb-0"><?php echo htmlspecialchars($community->getDescription()); ?></p>
                                                </div>
                                                <span class="badge bg-design rounded-pill ms-auto"><?php echo $community->getTotalMembers(); ?></span>
                                            </div>
                                            <img src="images/topics/undraw_environment_iaus.png" class="custom-block-image img-fluid" alt="">
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 text-center">
                                <p>No communities found. <a href="communities.php">Create the first one!</a></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- Rest of your existing content -->
            
        </main>

        <footer class="site-footer section-padding">
            <!-- Your existing footer -->
        </footer>

        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/click-scroll.js"></script>
        <script src="js/custom.js"></script>

    </body>
</html>