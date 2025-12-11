<?php
require_once '../../Controller/ActionSdgMappingController.php';
require_once '../../Controller/ActionController.php';
require_once '../../Controller/SdgsController.php';

$mappingController = new ActionSdgMappingController();
$actionController = new ActionController();
$sdgsController = new SdgsController();

// Récupérer tous les mappings
$mappingsData = $mappingController->getAllMappings();

// Get search term if any
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

// Implémenter la recherche
if (!empty($search)) {
    $mappingsData = array_filter($mappingsData, function($mapping) use ($search) {
        // Recherche par nom d'action
        if (stripos($mapping['action_name'], $search) !== false) {
            return true;
        }
        
        // Recherche par titre SDG
        if (stripos($mapping['sdg_title'], $search) !== false) {
            return true;
        }
        
        // Recherche par numéro SDG (ex: "SDG 13" ou juste "13")
        if (stripos("SDG " . $mapping['mapping']->getSdgId(), $search) !== false) {
            return true;
        }
        if ($mapping['mapping']->getSdgId() == intval($search)) {
            return true;
        }
        
        return false;
    });
}

// Appliquer le filtre High Impact si spécifié
if ($filter === 'high-impact') {
    $mappingsData = array_filter($mappingsData, function($mapping) {
        return $mapping['mapping']->getImpactWeight() >= 1.5;
    });
}
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>SDG Tracker - Action & SDG Mappings</title>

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
            
            .mapping-card {
                background: white;
                border-radius: 16px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
                overflow: hidden;
                border: none;
                transition: all 0.3s ease;
                height: 100%;
                margin-bottom: 25px;
            }
            
            .mapping-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            }
            
            .mapping-header {
                padding: 25px;
                position: relative;
                color: white;
            }
            
            .action-section {
                background: linear-gradient(135deg, #13547a 0%, #80d0c7 100%);
                padding: 20px;
                border-radius: 12px 12px 0 0;
            }
            
            .sdg-section {
                padding: 20px;
                text-align: center;
            }
            
            .mapping-icon {
                width: 50px;
                height: 50px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 15px;
                font-size: 1.2rem;
                backdrop-filter: blur(10px);
            }
            
            .action-title {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 700;
                font-size: 1.2rem;
                color: white;
                margin-bottom: 8px;
                line-height: 1.3;
            }
            
            .action-description {
                color: rgba(255, 255, 255, 0.9);
                font-size: 0.85rem;
                line-height: 1.4;
                margin-bottom: 0;
            }
            
            .sdg-number {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 800;
                font-size: 2rem;
                color: white;
                margin-bottom: 5px;
            }
            
            .sdg-title {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 600;
                font-size: 1rem;
                color: white;
                line-height: 1.2;
            }
            
            .mapping-content {
                padding: 25px;
            }
            
            .impact-info {
                text-align: center;
                margin-bottom: 20px;
            }
            
            .impact-badge {
                background: linear-gradient(45deg, #13547a, #80d0c7);
                color: white;
                padding: 10px 20px;
                border-radius: 25px;
                font-weight: 700;
                font-size: 0.9rem;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            
            .impact-description {
                color: #6b7280;
                font-size: 0.85rem;
                text-align: center;
                margin-top: 8px;
            }
            
            .benefits-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
                margin-bottom: 20px;
            }
            
            .benefit-item {
                text-align: center;
                padding: 15px;
                border-radius: 12px;
                background: #f8fafc;
                transition: all 0.3s ease;
            }
            
            .benefit-item:hover {
                background: #f0f9f8;
                transform: translateY(-2px);
            }
            
            .benefit-icon {
                font-size: 1.2rem;
                margin-bottom: 8px;
            }
            
            .benefit-value {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 700;
                font-size: 1rem;
                color: #13547a;
                display: block;
                margin-bottom: 4px;
            }
            
            .benefit-label {
                font-size: 0.75rem;
                color: #6b7280;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-weight: 600;
            }
            
            .mapping-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding-top: 20px;
                border-top: 1px solid #f1f5f9;
            }
            
            .learn-more-btn {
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
            
            .learn-more-btn:hover {
                background: linear-gradient(45deg, #0f4568, #6bc4bb);
                transform: translateY(-2px);
                color: white;
                text-decoration: none;
            }
            
            .mapping-badge {
                background: #f0f9f8;
                color: #13547a;
                padding: 8px 16px;
                border-radius: 20px;
                font-weight: 600;
                font-size: 0.85rem;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-family: 'Inter', sans-serif;
                border: 2px solid #80d0c7;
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
                text-decoration: none;
                display: inline-block;
            }
            
            .filter-btn:hover, .filter-btn.active {
                background: #13547a;
                border-color: #13547a;
                color: white;
                text-decoration: none;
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

            .active-filters {
                background: #f8f9fa;
                border-radius: 8px;
                padding: 15px;
                margin-bottom: 20px;
                border-left: 4px solid #13547a;
            }

            .active-filter-item {
                background: #13547a;
                color: white;
                padding: 8px 16px;
                border-radius: 20px;
                font-weight: 600;
                font-size: 0.9rem;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-right: 10px;
                margin-bottom: 5px;
            }

            .clear-filter-btn {
                background: #6c757d;
                color: white;
                border: none;
                padding: 8px 16px;
                border-radius: 20px;
                font-weight: 600;
                font-size: 0.9rem;
                cursor: pointer;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                text-decoration: none;
            }

            .clear-filter-btn:hover {
                background: #5a6268;
                color: white;
                text-decoration: none;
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
                
                .benefits-grid {
                    grid-template-columns: 1fr;
                    gap: 10px;
                }
                
                .mapping-footer {
                    flex-direction: column;
                    gap: 15px;
                    text-align: center;
                }

                .filter-buttons {
                    gap: 5px;
                }

                .filter-btn {
                    padding: 8px 12px;
                    font-size: 0.8rem;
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
                                    <li class="breadcrumb-item active" aria-current="page">Action-SDG Mappings</li>
                                </ol>
                            </nav>
                            <h2 class="text-white">Action-SDG Mappings</h2>
                            <p class="text-white">Discover how eco actions contribute to achieving the Sustainable Development Goals</p>
                        </div>

                        <div class="col-lg-4 col-12">
                            <form method="GET" class="custom-form mt-4 mt-lg-0" role="search">
                                <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                                <div class="search-container">
                                    <?php if (!empty($search)): ?>
                                        <a href="action_sdg_mappings.php<?= !empty($filter) ? '?filter=' . htmlspecialchars($filter) : '' ?>" class="clear-btn">
                                            <i class="bi bi-x-circle"></i> Clear
                                        </a>
                                    <?php endif; ?>
                                    <input name="search" type="search" class="search-input" 
                                           placeholder="Search by action name, SDG, or number..." 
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
                                    <div class="stat-large-number"><?= count($mappingsData) ?></div>
                                    <div class="stat-large-label">Mappings</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number">17</div>
                                    <div class="stat-large-label">SDGs Covered</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number">50+</div>
                                    <div class="stat-large-label">Eco Actions</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-large">
                                    <div class="stat-large-number">∞</div>
                                    <div class="stat-large-label">Impact Potential</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active Filters Display -->
                    <?php if (!empty($search) || !empty($filter)): ?>
                    <div class="active-filters">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="me-3">Active Filters:</strong>
                                <?php if (!empty($search)): ?>
                                    <span class="active-filter-item">
                                        <i class="bi bi-search"></i> Search: "<?= htmlspecialchars($search) ?>"
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($filter)): ?>
                                    <span class="active-filter-item">
                                        <i class="bi bi-funnel"></i> High Impact (1.5+)
                                    </span>
                                <?php endif; ?>
                            </div>
                            <a href="action_sdg_mappings.php" class="clear-filter-btn">
                                <i class="bi bi-x-circle"></i> Clear All
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Filter Buttons -->
                    <div class="filter-buttons">
                        <a href="action_sdg_mappings.php" class="filter-btn <?= empty($filter) ? 'active' : '' ?>">
                            All Mappings
                        </a>
                        <a href="action_sdg_mappings.php?filter=high-impact" class="filter-btn <?= $filter === 'high-impact' ? 'active' : '' ?>">
                            <i class="bi bi-graph-up-arrow"></i> High Impact (1.5+)
                        </a>
                    </div>

                    <!-- Mappings Grid -->
                    <div class="row">
                        <?php if (empty($mappingsData)): ?>
                            <div class="col-12">
                                <div class="empty-state">
                                    <?php if (!empty($search) || !empty($filter)): ?>
                                        <i class="bi bi-search display-4 text-muted mb-3"></i>
                                        <h4 class="text-muted">No mappings found</h4>
                                        <p class="text-muted">
                                            <?php if (!empty($search)): ?>
                                                No results for "<?= htmlspecialchars($search) ?>"
                                            <?php endif; ?>
                                            <?php if (!empty($filter)): ?>
                                                with filter "High Impact"
                                            <?php endif; ?>
                                        </p>
                                        <p class="text-muted">
                                            <a href="action_sdg_mappings.php" class="text-success">View all mappings</a> or try different search terms
                                        </p>
                                    <?php else: ?>
                                        <i class="bi bi-inbox display-4 text-muted mb-3"></i>
                                        <h4 class="text-muted">No mappings available</h4>
                                        <p class="text-muted">Check back later for new action-SDG mappings</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($mappingsData as $mapping): ?>
                            <?php 
                                // Récupérer les détails complets de l'action
                                $action = $actionController->getActionById($mapping['mapping']->getActionId());
                            ?>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="mapping-card">
                                    <div class="mapping-header">
                                        <!-- Section Action -->
                                        <div class="action-section">
                                            <div class="mapping-icon">
                                                <i class="bi bi-link-45deg"></i>
                                            </div>
                                            <h3 class="action-title"><?= htmlspecialchars($mapping['action_name']) ?></h3>
                                            <?php if ($action): ?>
                                                <p class="action-description">
                                                    <?= htmlspecialchars($action->getDescription()) ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Section SDG -->
                                        <div class="sdg-section sdg-<?= $mapping['mapping']->getSdgId() ?>">
                                            <div class="sdg-number">SDG <?= $mapping['mapping']->getSdgId() ?></div>
                                            <h4 class="sdg-title"><?= htmlspecialchars($mapping['sdg_title']) ?></h4>
                                        </div>
                                    </div>
                                    
                                    <div class="mapping-content">
                                        <!-- Impact Information -->
                                        <div class="impact-info">
                                            <span class="impact-badge">
                                                <i class="bi bi-lightning-charge"></i> 
                                                Impact Weight: <?= htmlspecialchars($mapping['mapping']->getImpactWeight()) ?>
                                            </span>
                                            <p class="impact-description">
                                                This action significantly contributes to achieving this Sustainable Development Goal
                                            </p>
                                        </div>
                                        
                                        <!-- Benefits Grid -->
                                        <div class="benefits-grid">
                                            <div class="benefit-item">
                                                <div class="benefit-icon text-success">
                                                    <i class="bi bi-cloud-check"></i>
                                                </div>
                                                <span class="benefit-value">
                                                    <?= $action ? htmlspecialchars($action->getCo2SavedKg()) : '0' ?> kg
                                                </span>
                                                <span class="benefit-label">CO2 Reduction</span>
                                            </div>
                                            <div class="benefit-item">
                                                <div class="benefit-icon text-primary">
                                                    <i class="bi bi-droplet"></i>
                                                </div>
                                                <span class="benefit-value">
                                                    <?= $action ? htmlspecialchars($action->getWaterSavedLiters()) : '0' ?> L
                                                </span>
                                                <span class="benefit-label">Water Saved</span>
                                            </div>
                                            <div class="benefit-item">
                                                <div class="benefit-icon text-warning">
                                                    <i class="bi bi-lightning-charge"></i>
                                                </div>
                                                <span class="benefit-value">
                                                    <?= $action ? htmlspecialchars($action->getEnergySavedKwh()) : '0' ?> kWh
                                                </span>
                                                <span class="benefit-label">Energy Saved</span>
                                            </div>
                                            <div class="benefit-item">
                                                <div class="benefit-icon text-info">
                                                    <i class="bi bi-star"></i>
                                                </div>
                                                <span class="benefit-value">
                                                    <?= $action ? htmlspecialchars($action->getPointsValue()) : '0' ?>
                                                </span>
                                                <span class="benefit-label">Points</span>
                                            </div>
                                        </div>
                                        
                                        <div class="mapping-footer">
                                            <span class="mapping-badge">
                                                <i class="bi bi-diagram-3"></i> Direct Mapping
                                            </span>
                                            <a href="listActions.php" class="learn-more-btn">
                                                <i class="bi bi-arrow-right"></i> Learn More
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
                                <a href="action_sdg_mappings.php" class="site-footer-link">Mappings</a>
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

            // Observe all mapping cards
            document.querySelectorAll('.mapping-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
        </script>

    </body>
</html>