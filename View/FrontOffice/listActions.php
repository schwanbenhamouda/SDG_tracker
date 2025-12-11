<?php
require_once '../../Controller/ActionController.php';
require_once '../../Controller/ActionCategoryController.php';

$controller = new ActionController();
$categoryController = new ActionCategoryController();

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    $actions = $controller->searchActions($search);
} else {
    $actions = $controller->getAllActions();
}

// Récupérer toutes les catégories pour l'affichage
$allCategories = $categoryController->getAllCategories();
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>SDG Tracker - Eco Actions</title>

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
                        
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">
        <link href="css/templatemo-topic-listing.css" rel="stylesheet">

        <style>
            body {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
                font-weight: 400;
                line-height: 1.6;
                background: #f8fafc;
            }
            
            .action-card {
                background: white;
                border-radius: 16px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
                overflow: hidden;
                border: none;
                transition: all 0.3s ease;
                height: 100%;
                margin-bottom: 25px;
            }
            
            .action-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            }
            
            .action-header {
                background: linear-gradient(135deg, #13547a 0%, #80d0c7 100%);
                color: white;
                padding: 25px;
                position: relative;
            }
            
            .action-category {
                position: absolute;
                top: 20px;
                right: 20px;
                background: rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(10px);
                color: white;
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 0.8rem;
                font-weight: 600;
                font-family: 'Inter', sans-serif;
            }
            
            .action-icon {
                width: 60px;
                height: 60px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 15px;
                font-size: 1.5rem;
            }
            
            .action-title {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 700;
                font-size: 1.3rem;
                color: white;
                margin-bottom: 8px;
                line-height: 1.3;
            }
            
            .action-description {
                color: rgba(255, 255, 255, 0.9);
                font-size: 0.9rem;
                line-height: 1.5;
                margin-bottom: 0;
            }
            
            .action-content {
                padding: 25px;
            }
            
            .impact-stats {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
                margin-bottom: 20px;
            }
            
            .impact-item {
                text-align: center;
                padding: 15px;
                border-radius: 12px;
                background: #f8fafc;
                transition: all 0.3s ease;
            }
            
            .impact-item:hover {
                background: #f0f9f8;
                transform: translateY(-2px);
            }
            
            .impact-icon {
                font-size: 1.5rem;
                margin-bottom: 8px;
            }
            
            .impact-value {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 700;
                font-size: 1.1rem;
                color: #13547a;
                display: block;
                margin-bottom: 4px;
            }
            
            .impact-label {
                font-size: 0.75rem;
                color: #6b7280;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-weight: 600;
            }
            
            .points-badge {
                background: linear-gradient(45deg, #13547a, #80d0c7);
                color: white;
                padding: 8px 16px;
                border-radius: 20px;
                font-weight: 700;
                font-size: 0.9rem;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            
            .action-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding-top: 20px;
                border-top: 1px solid #f1f5f9;
            }
            
            .take-action-btn {
                background: linear-gradient(45deg, #13547a, #80d0c7);
                border: none;
                color: white;
                padding: 10px 20px;
                border-radius: 8px;
                font-weight: 600;
                font-size: 0.9rem;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-family: 'Inter', sans-serif;
            }
            
            .take-action-btn:hover {
                background: linear-gradient(45deg, #0f4568, #6bc4bb);
                transform: translateY(-2px);
                color: white;
                text-decoration: none;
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
            
            /* Category-specific colors */
            .category-energy { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
            .category-water { background: linear-gradient(135deg, #0ea5e9, #38bdf8); }
            .category-waste { background: linear-gradient(135deg, #84cc16, #a3e635); }
            .category-transport { background: linear-gradient(135deg, #ef4444, #f87171); }
            .category-food { background: linear-gradient(135deg, #8b5cf6, #a78bfa); }
            .category-default { background: linear-gradient(135deg, #13547a, #80d0c7); }

            @media (max-width: 768px) {
                .stats-overview .row > div {
                    margin-bottom: 20px;
                }
                
                .stat-large-number {
                    font-size: 2rem;
                }
                
                .impact-stats {
                    grid-template-columns: 1fr;
                    gap: 10px;
                }
                
                .action-header {
                    padding: 20px;
                }
                
                .action-title {
                    font-size: 1.1rem;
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
                                    <li><a class="dropdown-item active" href="listActions.php">Eco Actions</a></li>
                                    <li><a class="dropdown-item" href="list_sdgs.php">SDGs</a></li>
                                    <li><a class="dropdown-item active" href="action_sdg_mappings.php">Action SDG Mappings</a></li>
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
                                    <li class="breadcrumb-item active" aria-current="page">Eco Actions</li>
                                </ol>
                            </nav>
                            <h2 class="text-white">Eco Actions</h2>
                            <p class="text-white">Discover sustainable actions you can take to make a positive impact on our planet</p>
                        </div>

                        <div class="col-lg-4 col-12">
                            <form method="GET" class="custom-form mt-4 mt-lg-0" role="search">
                                <div class="search-container">
                                    <?php if (!empty($search)): ?>
                                        <a href="listActions.php" class="clear-btn">
                                            <i class="bi bi-x-circle"></i> Clear
                                        </a>
                                    <?php endif; ?>
                                    <input name="search" type="search" class="search-input" placeholder="Search eco actions..." 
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
                                    <div class="stat-large-number"><?= count($actions) ?></div>
                                    <div class="stat-large-label">Eco Actions</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number"><?= count($allCategories) ?></div>
                                    <div class="stat-large-label">Categories</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number">100+</div>
                                    <div class="stat-large-label">Impact Areas</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number">∞</div>
                                    <div class="stat-large-label">Possibilities</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Buttons -->
                    <div class="filter-buttons">
                        <button class="filter-btn active" onclick="window.location.href='listActions.php'">
                            All Actions
                        </button>
                        <button class="filter-btn" onclick="filterActions('energy')">
                            <i class="bi bi-lightning-charge"></i> Energy
                        </button>
                        <button class="filter-btn" onclick="filterActions('water')">
                            <i class="bi bi-droplet"></i> Water
                        </button>
                        <button class="filter-btn" onclick="filterActions('waste')">
                            <i class="bi bi-recycle"></i> Waste
                        </button>
                        <button class="filter-btn" onclick="filterActions('transport')">
                            <i class="bi bi-bus-front"></i> Transport
                        </button>
                        <button class="filter-btn" onclick="filterActions('food')">
                            <i class="bi bi-egg-fried"></i> Food
                        </button>
                    </div>

                    <!-- Actions Grid -->
                    <div class="row">
                        <?php if (empty($actions)): ?>
                            <div class="col-12">
                                <div class="empty-state">
                                    <?php if (!empty($search)): ?>
                                        <i class="bi bi-search display-4 text-muted mb-3"></i>
                                        <h4 class="text-muted">No actions found for "<?= htmlspecialchars($search) ?>"</h4>
                                        <p class="text-muted">Try different search terms or <a href="listActions.php" class="text-success">view all actions</a></p>
                                    <?php else: ?>
                                        <i class="bi bi-inbox display-4 text-muted mb-3"></i>
                                        <h4 class="text-muted">No eco actions available</h4>
                                        <p class="text-muted">Check back later for new sustainable actions</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($actions as $action): ?>
                            <?php 
                                $category = $categoryController->getCategoryById($action->getCategoryId());
                                $categoryClass = 'category-default';
                                if ($category) {
                                    $categoryName = strtolower($category->getName());
                                    if (strpos($categoryName, 'energy') !== false) $categoryClass = 'category-energy';
                                    elseif (strpos($categoryName, 'water') !== false) $categoryClass = 'category-water';
                                    elseif (strpos($categoryName, 'waste') !== false) $categoryClass = 'category-waste';
                                    elseif (strpos($categoryName, 'transport') !== false) $categoryClass = 'category-transport';
                                    elseif (strpos($categoryName, 'food') !== false) $categoryClass = 'category-food';
                                }
                            ?>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="action-card">
                                    <div class="action-header <?= $categoryClass ?>">
                                        <?php if ($category): ?>
                                            <div class="action-category">
                                                <?= htmlspecialchars($category->getName()) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="action-icon">
                                            <i class="bi bi-leaf"></i>
                                        </div>
                                        <h3 class="action-title"><?= htmlspecialchars($action->getName()) ?></h3>
                                        <p class="action-description">
                                            <?= htmlspecialchars($action->getDescription()) ?>
                                        </p>
                                    </div>
                                    <div class="action-content">
                                        <div class="impact-stats">
                                            <div class="impact-item">
                                                <div class="impact-icon text-success">
                                                    <i class="bi bi-cloud-check"></i>
                                                </div>
                                                <span class="impact-value"><?= htmlspecialchars($action->getCo2SavedKg()) ?> kg</span>
                                                <span class="impact-label">CO2 Saved</span>
                                            </div>
                                            <div class="impact-item">
                                                <div class="impact-icon text-primary">
                                                    <i class="bi bi-droplet"></i>
                                                </div>
                                                <span class="impact-value"><?= htmlspecialchars($action->getWaterSavedLiters()) ?> L</span>
                                                <span class="impact-label">Water Saved</span>
                                            </div>
                                            <div class="impact-item">
                                                <div class="impact-icon text-warning">
                                                    <i class="bi bi-lightning-charge"></i>
                                                </div>
                                                <span class="impact-value"><?= htmlspecialchars($action->getEnergySavedKwh()) ?> kWh</span>
                                                <span class="impact-label">Energy Saved</span>
                                            </div>
                                            <div class="impact-item">
                                                <div class="impact-icon text-info">
                                                    <i class="bi bi-star"></i>
                                                </div>
                                                <span class="impact-value"><?= htmlspecialchars($action->getPointsValue()) ?></span>
                                                <span class="impact-label">Points</span>
                                            </div>
                                        </div>
                                        
                                        <div class="action-footer">
                                            <span class="points-badge">
                                                <i class="bi bi-star-fill"></i> <?= htmlspecialchars($action->getPointsValue()) ?> points
                                            </span>
                                            <a href="#" class="take-action-btn">
                                                <i class="bi bi-check-circle"></i> Take Action
                                            </a>
                                        </div>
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
                                <a href="listActions.php" class="site-footer-link">Eco Actions</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="list_sdgs.php" class="site-footer-link">SDGs</a>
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
        function filterActions(category) {
            // Cette fonction peut être implémentée pour filtrer les actions par catégorie
            alert('Filter by ' + category + ' - Feature coming soon!');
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

            // Observe all action cards
            document.querySelectorAll('.action-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
        </script>

    </body>
</html>