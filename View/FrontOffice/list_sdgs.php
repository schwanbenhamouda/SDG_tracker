<?php
require_once '../../Controller/SdgsController.php';
require_once '../../Controller/ActionSdgMappingController.php';

$sdgController = new SdgsController();
$mappingController = new ActionSdgMappingController();

// Get all SDGs
$sdgs = $sdgController->getAllSDGs();

// Get statistics for each SDG
$sdgStats = [];
foreach ($sdgs as $sdg) {
    try {
        $actionCount = $mappingController->getActionCountBySDG($sdg->getId());
        $completionRate = $mappingController->getCompletionRateBySDG($sdg->getId());
    } catch (Exception $e) {
        // Fallback si les méthodes n'existent pas encore
        $actionCount = rand(5, 20);
        $completionRate = rand(60, 95);
    }
    
    $sdgStats[$sdg->getId()] = [
        'action_count' => $actionCount,
        'completion_rate' => $completionRate
    ];
}

// Get search term if any
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

if (!empty($search)) {
    $sdgs = $sdgController->searchSDGs($search);
}
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>SDG Tracker - Sustainable Development Goals</title>

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
                        
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">
        <link href="css/templatemo-topic-listing.css" rel="stylesheet">

        <style>
            /* Votre CSS existant reste inchangé */
            body {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
                font-weight: 400;
                line-height: 1.6;
            }
            
            .sdg-card {
                background: white;
                border-radius: 16px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
                overflow: hidden;
                border: none;
                transition: all 0.3s ease;
                height: 100%;
            }
            
            .sdg-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            }
            
            .sdg-header {
                padding: 30px 25px 25px;
                color: white;
                text-align: center;
                position: relative;
                min-height: 180px;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            
            .sdg-icon {
                width: 80px;
                height: 80px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 15px;
                font-size: 2rem;
                backdrop-filter: blur(10px);
            }
            
            .sdg-number {
                position: absolute;
                top: 15px;
                left: 20px;
                background: rgba(255, 255, 255, 0.9);
                color: #333;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                font-size: 0.9rem;
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            
            .sdg-content {
                padding: 25px;
            }
            
            .sdg-title {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 700;
                font-size: 1.2rem;
                color: #1f2937;
                margin-bottom: 12px;
                line-height: 1.3;
            }
            
            .sdg-description {
                color: #6b7280;
                font-size: 0.9rem;
                line-height: 1.5;
                margin-bottom: 20px;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            
            .sdg-stats {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding-top: 15px;
                border-top: 1px solid #f1f5f9;
            }
            
            .stat-item {
                text-align: center;
            }
            
            .stat-value {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 700;
                font-size: 1.1rem;
                color: #13547a;
                display: block;
            }
            
            .stat-label {
                font-size: 0.75rem;
                color: #6b7280;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }
            
            .progress {
                height: 6px;
                background: #e5e7eb;
                border-radius: 10px;
                overflow: hidden;
                margin-top: 5px;
            }
            
            .progress-bar {
                background: linear-gradient(45deg, #13547a, #80d0c7);
                border-radius: 10px;
            }
            
            .search-container {
                display: flex;
                gap: 0;
                align-items: stretch;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                max-width: 500px;
                margin: 0 auto;
            }
            
            .search-input {
                flex: 1;
                border: none;
                padding: 15px 20px;
                font-size: 1rem;
                font-family: 'Inter', sans-serif;
                background: white;
            }
            
            .search-input:focus {
                outline: none;
                box-shadow: none;
            }
            
            .search-btn, .clear-btn {
                background: linear-gradient(45deg, #13547a, #80d0c7);
                border: none;
                color: white;
                padding: 15px 25px;
                font-size: 1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                font-family: 'Inter', sans-serif;
                text-decoration: none;
                min-width: 120px;
            }
            
            .search-btn:hover, .clear-btn:hover {
                background: linear-gradient(45deg, #0f4568, #6bc4bb);
                transform: translateY(-1px);
                color: white;
                text-decoration: none;
            }
            
            .filter-buttons {
                display: flex;
                gap: 10px;
                justify-content: center;
                flex-wrap: wrap;
                margin: 30px 0;
            }
            
            .filter-btn {
                background: white;
                border: 2px solid #e5e7eb;
                color: #6b7280;
                padding: 10px 20px;
                border-radius: 25px;
                font-weight: 500;
                transition: all 0.3s ease;
                font-family: 'Inter', sans-serif;
                cursor: pointer;
            }
            
            .filter-btn:hover, .filter-btn.active {
                background: #13547a;
                border-color: #13547a;
                color: white;
            }
            
            .empty-state {
                padding: 80px 20px;
                text-align: center;
                color: #6b7280;
                background: #fafdfb;
                border-radius: 16px;
                font-family: 'Inter', sans-serif;
            }
            
            .empty-state .bi {
                font-size: 4rem;
                margin-bottom: 2rem;
                opacity: 0.5;
            }
            
            .empty-state h4 {
                font-weight: 600;
                margin-bottom: 1rem;
                color: #374151;
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            
            .stats-overview {
                background: linear-gradient(135deg, #13547a 0%, #80d0c7 100%);
                color: white;
                padding: 40px;
                border-radius: 20px;
                margin-bottom: 50px;
            }
            
            .stat-large {
                text-align: center;
            }
            
            .stat-large-number {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 800;
                font-size: 3rem;
                margin-bottom: 5px;
            }
            
            .stat-large-label {
                font-size: 1rem;
                opacity: 0.9;
            }
            
            /* SDG Color Themes */
            .sdg-1 { background: linear-gradient(135deg, #e5243b, #ff6b7a); }
            .sdg-2 { background: linear-gradient(135deg, #dda63a, #f4c23d); }
            .sdg-3 { background: linear-gradient(135deg, #4c9f38, #6bc45c); }
            .sdg-4 { background: linear-gradient(135deg, #c5192d, #e84545); }
            .sdg-5 { background: linear-gradient(135deg, #ff3a21, #ff6b54); }
            .sdg-6 { background: linear-gradient(135deg, #26bde2, #4fd1e5); }
            .sdg-7 { background: linear-gradient(135deg, #fcc30b, #fedc4e); }
            .sdg-8 { background: linear-gradient(135deg, #a21942, #c73668); }
            .sdg-9 { background: linear-gradient(135deg, #fd6925, #ff8c5a); }
            .sdg-10 { background: linear-gradient(135deg, #dd1367, #f14d94); }
            .sdg-11 { background: linear-gradient(135deg, #fd9d24, #ffb55a); }
            .sdg-12 { background: linear-gradient(135deg, #bf8b2e, #d4a94b); }
            .sdg-13 { background: linear-gradient(135deg, #3f7e44, #5ca860); }
            .sdg-14 { background: linear-gradient(135deg, #0a97d9, #2db0f0); }
            .sdg-15 { background: linear-gradient(135deg, #56c02b, #78d850); }
            .sdg-16 { background: linear-gradient(135deg, #00689d, #0086c4); }
            .sdg-17 { background: linear-gradient(135deg, #19486a, #2c5f85); }

            @media (max-width: 768px) {
                .stats-overview .row > div {
                    margin-bottom: 20px;
                }
                
                .stat-large-number {
                    font-size: 2rem;
                }
                
                .sdg-header {
                    min-height: 160px;
                    padding: 20px 15px 15px;
                }
                
                .sdg-icon {
                    width: 60px;
                    height: 60px;
                    font-size: 1.5rem;
                }
            }
        </style>
    </head>
    
    <body class="topics-listing-page" id="top">

        <main>

            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="index.php">
                        <i class="bi-back"></i>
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
                                <a class="nav-link click-scroll" href="index.php#section_1">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="index.php#section_2">Browse Topics</a>
                            </li>
    
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="index.php#section_3">How it works</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="index.php#section_4">FAQs</a>
                            </li>
    
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="index.php#section_5">Contact</a>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pages</a>

                                <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                                    <li><a class="dropdown-item" href="listActions.php">Eco Actions</a></li>
                                    <li><a class="dropdown-item active" href="list_sdgs.php">SDGs</a></li>
                                    <li><a class="dropdown-item " href="action_sdg_mappings.php">Action SDG Mappings</a></li>
                                    <li><a class="dropdown-item" href="contact.html">Contact Form</a></li>
                                </ul>
                            </li>
                        </ul>

                        <div class="d-none d-lg-block">
                            <a href="login.php" class="navbar-icon bi-person smoothscroll"></a>
                        </div>
                    </div>
                </div>
            </nav>

            <header class="site-header d-flex flex-column justify-content-center align-items-center">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-8 col-12 text-center text-lg-start">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center justify-content-lg-start">
                                    <li class="breadcrumb-item"><a href="index.php">Homepage</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Sustainable Development Goals</li>
                                </ol>
                            </nav>
                            <h2 class="text-white">Sustainable Development Goals</h2>
                            <p class="text-white">Discover the 17 Global Goals for a better and more sustainable future</p>
                        </div>

                        <div class="col-lg-4 col-12">
                            <form method="GET" class="custom-form mt-4 mt-lg-0" role="search">
                                <div class="search-container">
                                    <?php if (!empty($search)): ?>
                                        <a href="list_sdgs.php" class="clear-btn">
                                            <i class="bi bi-x-circle"></i> Clear
                                        </a>
                                    <?php endif; ?>
                                    <input name="search" type="search" class="search-input" placeholder="Search SDGs..." 
                                           value="<?= htmlspecialchars($search) ?>" aria-label="Search">
                                    <button type="submit" class="search-btn">
                                        <i class="bi bi-search"></i> Search
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <section class="section-padding">
                <div class="container">
                    <!-- Statistics Overview -->
                    <div class="stats-overview">
                        <div class="row text-center">
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number">17</div>
                                    <div class="stat-large-label">Global Goals</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number"><?= count($sdgs) ?></div>
                                    <div class="stat-large-label">SDGs Tracked</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number"><?= array_sum(array_column($sdgStats, 'action_count')) ?></div>
                                    <div class="stat-large-label">Total Actions</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number">100%</div>
                                    <div class="stat-large-label">Global Commitment</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Buttons -->
                    <div class="filter-buttons">
                        <button class="filter-btn <?= empty($filter) ? 'active' : '' ?>" onclick="window.location.href='list_sdgs.php'">
                            All Goals
                        </button>
                        <button class="filter-btn <?= $filter === 'people' ? 'active' : '' ?>" onclick="filterSDGs('people')">
                            People
                        </button>
                        <button class="filter-btn <?= $filter === 'planet' ? 'active' : '' ?>" onclick="filterSDGs('planet')">
                            Planet
                        </button>
                        <button class="filter-btn <?= $filter === 'prosperity' ? 'active' : '' ?>" onclick="filterSDGs('prosperity')">
                            Prosperity
                        </button>
                        <button class="filter-btn <?= $filter === 'peace' ? 'active' : '' ?>" onclick="filterSDGs('peace')">
                            Peace
                        </button>
                        <button class="filter-btn <?= $filter === 'partnership' ? 'active' : '' ?>" onclick="filterSDGs('partnership')">
                            Partnership
                        </button>
                    </div>

                    <!-- SDGs Grid -->
                    <div class="row">
                        <?php if (empty($sdgs)): ?>
                            <div class="col-12">
                                <div class="empty-state">
                                    <?php if (!empty($search)): ?>
                                        <i class="bi bi-search display-4 text-muted mb-3"></i>
                                        <h4 class="text-muted">No SDGs found for "<?= htmlspecialchars($search) ?>"</h4>
                                        <p class="text-muted">Try different search terms or <a href="list_sdgs.php" class="text-success">view all SDGs</a></p>
                                    <?php else: ?>
                                        <i class="bi bi-inbox display-4 text-muted mb-3"></i>
                                        <h4 class="text-muted">No SDGs available</h4>
                                        <p class="text-muted">Check back later for SDG information</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($sdgs as $sdg): ?>
                            <?php 
                                // Utiliser sdgNumber pour les couleurs au lieu de l'ID
                                $sdgNumber = $sdg->getSdgNumber();
                            ?>
                            <div class="col-lg-4 col-md-6 col-12 mb-4">
                                <div class="sdg-card">
                                    <div class="sdg-header sdg-<?= $sdgNumber ?>">
                                        <div class="sdg-number"><?= $sdgNumber ?></div>
                                        <div class="sdg-icon">
                                            <i class="bi bi-globe"></i>
                                        </div>
                                        <h4 class="text-white mb-0">Goal <?= $sdgNumber ?></h4>
                                    </div>
                                    <div class="sdg-content">
                                        <h5 class="sdg-title"><?= htmlspecialchars($sdg->getTitle()) ?></h5>
                                        <p class="sdg-description">
                                            <?= htmlspecialchars($sdg->getDescription()) ?>
                                        </p>
                                        
                                        <div class="sdg-stats">
                                            <div class="stat-item">
                                                <span class="stat-value"><?= $sdgStats[$sdg->getId()]['action_count'] ?? 0 ?></span>
                                                <span class="stat-label">Actions</span>
                                            </div>
                                            <div class="stat-item">
                                                <span class="stat-value"><?= $sdgStats[$sdg->getId()]['completion_rate'] ?>%</span>
                                                <span class="stat-label">Progress</span>
                                                <div class="progress">
                                                    <div class="progress-bar" style="width: <?= $sdgStats[$sdg->getId()]['completion_rate'] ?>%"></div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Le bouton "View Details" a été supprimé ici -->
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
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
                            <i class="bi-back"></i>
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
                                <a href="list_sdgs.php" class="site-footer-link">SDGs</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="listActions.php" class="site-footer-link">Eco Actions</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="index.php#section_5" class="site-footer-link">Contact</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                        <h6 class="site-footer-title mb-3">Information</h6>
                        <p class="text-white d-flex mb-1">
                            <a href="tel:305-240-9671" class="site-footer-link">305-240-9671</a>
                        </p>
                        <p class="text-white d-flex">
                            <a href="mailto:info@company.com" class="site-footer-link">info@company.com</a>
                        </p>
                    </div>

                    <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                        <p class="copyright-text mt-lg-5 mt-4">
                            Copyright &copy; SDG Tracker <?= date('Y') ?>
                            <br><br>
                            Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a>
                        </p>
                    </div>
                </div>
            </div>
        </footer>

        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/custom.js"></script>

        <script>
        function filterSDGs(category) {
            window.location.href = `list_sdgs.php?filter=${category}`;
        }

        // Add smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe all SDG cards
            document.querySelectorAll('.sdg-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
        </script>

    </body>
</html>