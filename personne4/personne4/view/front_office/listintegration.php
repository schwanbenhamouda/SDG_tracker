<?php
require_once __DIR__ . '/../../controller/integrationController.php';


// Instanciation du controller
$integrationC = new IntegrationC();

// Récupérer toutes les intégrations
$integrations = $integrationC->getAllIntegration();
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>SDG Tracker - API Integrations</title>

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
                        
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">
        <link href="css/templatemo-topic-listing.css" rel="stylesheet">

        <style>
            .integration-card {
                background: white;
                border-radius: 15px;
                padding: 25px;
                margin-bottom: 25px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.1);
                border-left: 5px solid #80d0c7;
                transition: all 0.3s ease;
                height: 100%;
            }
            
            .integration-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            }
            
            .status-badge {
                padding: 8px 15px;
                border-radius: 20px;
                font-size: 0.8rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            .status-active {
                background: linear-gradient(45deg, #00b09b, #96c93d);
                color: white;
            }
            
            .status-inactive {
                background: linear-gradient(45deg, #ff6b6b, #ee5a24);
                color: white;
            }
            
            .status-pending {
                background: linear-gradient(45deg, #ffd93d, #ff9a3d);
                color: white;
            }
            
           .api-icon {
                width: 60px;
                height: 60px;
                border-radius: 15px;
                background: linear-gradient(135deg, #80d0c7 0%, #13547a 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.5rem;
                margin-bottom: 15px;
            }
            
            .integration-type {
                background: #e3f2fd;
                color: #1976d2;
                padding: 4px 12px;
                border-radius: 12px;
                font-size: 0.75rem;
                font-weight: 600;
            }
            
            .stats-card {
                background: linear-gradient(135deg, #80d0c7 0%, #13547a 100%);
                color: white;
                border-radius: 15px;
                padding: 30px;
                margin-bottom: 30px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            }
            
            .feature-badge {
                background: #e8f5e8;
                color: #2e7d32;
                padding: 6px 12px;
                border-radius: 10px;
                font-size: 0.75rem;
                margin-right: 8px;
                margin-bottom: 8px;
                display: inline-block;
            }

            /* Styles pour les suggestions d'API */
            .suggestions-section {
                border-radius: 20px;
                margin: 40px auto;
            }

            .suggestion-card {
                background: white;
                border-radius: 15px;
                padding: 25px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.08);
                border: 2px solid transparent;
                transition: all 0.3s ease;
                height: 100%;
                position: relative;
                overflow: hidden;
            }

            .suggestion-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(135deg, #80d0c7 0%, #13547a 100%);
            }

            .suggestion-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 40px rgba(0,0,0,0.15);
                border-color: #80d0c7;
            }

            .suggestion-header {
                display: flex;
                align-items: flex-start;
                margin-bottom: 15px;
                gap: 15px;
            }

            .suggestion-header .api-icon {
                width: 50px;
                height: 50px;
                border-radius: 12px;
                background: linear-gradient(135deg, #80d0c7 0%, #13547a 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.3rem;
                flex-shrink: 0;
            }

            .api-info {
                flex-grow: 1;
            }

            .api-info h5 {
                margin: 0 0 5px 0;
                color: #2c3e50;
                font-weight: 600;
            }

            .api-type {
                background: #e3f2fd;
                color: #1976d2;
                padding: 4px 10px;
                border-radius: 10px;
                font-size: 0.75rem;
                font-weight: 600;
            }

            .btn-quick-add {
                background: none;
                border: none;
                color: #80d0c7;
                font-size: 1.3rem;
                cursor: pointer;
                transition: all 0.3s ease;
                padding: 5px;
                border-radius: 50%;
            }

            .btn-quick-add:hover {
                color: #13547a;
                background: rgba(102, 126, 234, 0.1);
                transform: scale(1.1);
            }

            .api-description {
                color: #6c757d;
                font-size: 0.9rem;
                line-height: 1.5;
                margin-bottom: 15px;
                min-height: 60px;
            }

            .api-features {
                margin-bottom: 15px;
            }

            .feature-badge {
                background: #e8f5e8;
                color: #2e7d32;
                padding: 4px 10px;
                border-radius: 8px;
                font-size: 0.75rem;
                margin-right: 8px;
                margin-bottom: 8px;
                display: inline-block;
            }

            .suggestion-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding-top: 15px;
                border-top: 1px solid #e9ecef;
            }

            .popularity-score {
                color: #28a745;
                font-weight: 600;
            }

            .btn-view-details {
                background: transparent;
                border: 1px solid #80d0c7;
                color: #80d0c7;
                padding: 6px 15px;
                border-radius: 20px;
                font-size: 0.8rem;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .btn-view-details:hover {
                background: #80d0c7;
                color: white;
            }

            /* Badges de catégorie */
            .badge-sdg { background: linear-gradient(135deg, #00b09b, #96c93d); }
            .badge-finance { background: linear-gradient(135deg, #80d0c7, #13547a); }
            .badge-health { background: linear-gradient(135deg, #ff6b6b, #ee5a24); }
            .badge-education { background: linear-gradient(135deg, #ffd93d, #ff9a3d); }
            .badge-environment { background: linear-gradient(135deg, #4facfe, #00f2fe); }

            /* Animation d'apparition */
            .suggestion-card {
                opacity: 0;
                transform: translateY(30px);
                animation: fadeInUp 0.6s ease forwards;
            }

            .suggestion-card:nth-child(1) { animation-delay: 0.1s; }
            .suggestion-card:nth-child(2) { animation-delay: 0.2s; }
            .suggestion-card:nth-child(3) { animation-delay: 0.3s; }
            .suggestion-card:nth-child(4) { animation-delay: 0.4s; }
            .suggestion-card:nth-child(5) { animation-delay: 0.5s; }
            .suggestion-card:nth-child(6) { animation-delay: 0.6s; }

            @keyframes fadeInUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            /* Styles pour le modal de détails */
            .endpoints-list {
                max-height: 150px;
                overflow-y: auto;
            }

            .endpoint-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 12px;
                margin-bottom: 5px;
                background: #f8f9fa;
                border-radius: 6px;
                border-left: 3px solid #80d0c7;
            }

            .endpoint-item code {
                background: transparent;
                color: #495057;
                font-size: 0.85rem;
            }

            .api-full-description {
                line-height: 1.6;
                color: #495057;
                background: #f8f9fa;
                padding: 15px;
                border-radius: 8px;
                border-left: 4px solid #80d0c7;
            }

            .feature-badge-detail {
                background: linear-gradient(135deg, #80d0c7, #13547a);
                color: white;
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 0.8rem;
                margin-right: 8px;
                margin-bottom: 8px;
                display: inline-block;
            }

            .integration-form {
                background: #f8f9fa;
                border: 1px solid #e9ecef !important;
            }

            .integration-form h6 {
                color: #495057;
                margin-bottom: 15px;
                font-weight: 600;
            }

            /* Animation de spinner */
            .spinner {
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }

            /* Responsive */
            @media (max-width: 768px) {
                .endpoint-item {
                    flex-direction: column;
                    align-items: flex-start;
                }
                
                .endpoint-item small {
                    margin-top: 5px;
                }
            }
        </style>
    </head>
    
    <body id="top">

        <main>

            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="index.html">
                        <i class="bi-plug"></i>
                        <span>SDG Integrations</span>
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
                                <a class="nav-link click-scroll" href="#section_1">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_2">Integrations</a>
                            </li>
    
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_3">API Types</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_4">Features</a>
                            </li>
                        </ul>

                        <div class="d-none d-lg-block">
                            <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
                        </div>
                    </div>
                </div>
            </nav>
            

            <section class="hero-section d-flex justify-content-center align-items-center" id="section_1" style="background: linear-gradient(135deg, #80d0c7 0%, #13547a 100%);">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-12 mx-auto">
                            <h1 class="text-white text-center">API Integrations Hub</h1>
                            <h6 class="text-center text-white-50">Connect, Monitor, and Manage Your Sustainability Data Sources</h6>

                            <!-- Integration Stats -->
                            <div class="row mt-5">
                                <?php
                                $activeCount = 0;
                                $totalIntegrations = count($integrations);
                                foreach ($integrations as $integration) {
                                    if ($integration->getStatus() === 'active') {
                                        $activeCount++;
                                    }
                                }
                                ?>
                                <div class="col-md-4 text-center">
                                    <h2 class="text-white display-4"><?= $totalIntegrations ?></h2>
                                    <p class="text-white-50">Total Integrations</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h2 class="text-white display-4"><?= $activeCount ?></h2>
                                    <p class="text-white-50">Active Connections</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h2 class="text-white display-4"><?= count(array_unique(array_column($integrations, 'api_nom'))) ?></h2>
                                    <p class="text-white-50">Unique APIs</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- API Suggestions Section -->
            <section class="suggestions-section section-padding" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center mb-5">
                            <h2 class="mb-3">Recommended API Integrations</h2>
                            <p class="text-muted">Boost your SDG tracking with these popular data sources</p>
                        </div>
                    </div>

                    <div class="row" id="apiSuggestions">
                        <!-- Les suggestions seront chargées ici par JavaScript -->
                    </div>

                    <!-- Template caché pour les suggestions -->
                    <template id="suggestionTemplate">
                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="suggestion-card">
                                <div class="suggestion-header">
                                    <div class="api-icon">
                                        <i class="bi-globe"></i>
                                    </div>
                                    <div class="api-info">
                                        <h5 class="api-name">API Name</h5>
                                        <span class="api-type">REST API</span>
                                    </div>
                                    <button class="btn-quick-add" title="Quick Add">
                                        <i class="bi-plus-circle"></i>
                                    </button>
                                </div>
                    
                                <p class="api-description">API description goes here...</p>
                    
                                <div class="api-features">
                                    <span class="feature-badge">Real-time</span>
                                    <span class="feature-badge">Free Tier</span>
                                    <span class="feature-badge">SDG Data</span>
                                </div>
                    
                                <div class="suggestion-footer">
                                    <small class="text-muted">Popularity: <span class="popularity-score">85%</span></small>
                                    <button class="btn-view-details">View Details</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </section>



            <section class="explore-section section-padding" id="section_2">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="mb-4">Active Integrations</h2>
                            <p class="mb-5">Monitor and manage all your API connections in one place</p>
                        </div>
                    </div>

                    <!-- Integrations Grid -->
                    <div class="row">
                        <?php if (empty($integrations)): ?>
                            <div class="col-12 text-center">
                                <div class="alert alert-info">
                                    <i class="bi-info-circle me-2"></i>
                                    No integrations configured yet. Start connecting your APIs!
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($integrations as $integration): ?>
                                <div class="col-lg-4 col-md-6 col-12 mb-4">
                                    <div class="integration-card">
                                        <div class="api-icon">
                                            <i class="bi-plug"></i>
                                        </div>
                                        
                                        <div class="d-flex align-items-center mb-3">
                                            <h5 class="mb-0 flex-grow-1"><?= htmlspecialchars($integration->getApiNom()) ?></h5>
                                            <span class="integration-type"><?= htmlspecialchars($integration->getTypeIntegration()) ?></span>
                                        </div>

                                        <!-- Status Badge -->
                                        <div class="mb-3">
                                            <?php
                                            $status = $integration->getStatus();
                                            $statusClass = '';
                                            if ($status === 'active') {
                                                $statusClass = 'status-active';
                                            } elseif ($status === 'inactive') {
                                                $statusClass = 'status-inactive';
                                            } else {
                                                $statusClass = 'status-pending';
                                            }
                                            ?>
                                            <span class="status-badge <?= $statusClass ?>">
                                                <i class="bi-circle-fill me-1" style="font-size: 0.6rem;"></i>
                                                <?= ucfirst($status) ?>
                                            </span>
                                        </div>

                                        <!-- Integration Details -->
                                        <div class="integration-details">
                                            <div class="mb-2">
                                                <small class="text-muted">User ID:</small>
                                                <strong>#<?= $integration->getUserId() ?></strong>
                                            </div>
                                            
                                            <div class="mb-2">
                                                <small class="text-muted">Connected:</small>
                                                <strong><?= date('M j, Y', strtotime($integration->getDateIntegration())) ?></strong>
                                            </div>
                                            
                                            <?php if (!empty($integration->getDescription())): ?>
                                                <div class="mb-3">
                                                    <small class="text-muted">Description:</small>
                                                    <p class="mb-0 small"><?= htmlspecialchars($integration->getDescription()) ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Features -->
                                        <div class="mt-3">
                                            <span class="feature-badge">Data Sync</span>
                                            <span class="feature-badge">Real-time</span>
                                            <span class="feature-badge">Secure</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>


            <section class="timeline-section section-padding" id="section_3" style="background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%);">
                <div class="section-overlay"></div>

                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="text-white mb-4">Integration Types</h2>
                        </div>

                        <div class="col-lg-10 col-12 mx-auto">
                            <div class="timeline-container">
                                <ul class="vertical-scrollable-timeline" id="vertical-scrollable-timeline">
                                    <div class="list-progress">
                                        <div class="inner"></div>
                                    </div>

                                    <li>
                                        <h4 class="text-white mb-3">REST API</h4>
                                        <p class="text-white">Standard RESTful APIs for seamless data exchange and real-time synchronization with external services.</p>
                                        <div class="icon-holder">
                                            <i class="bi-cloud-arrow-down"></i>
                                        </div>
                                    </li>
                                    
                                    <li>
                                        <h4 class="text-white mb-3">Webhooks</h4>
                                        <p class="text-white">Event-driven webhooks for instant notifications and automated data updates from connected platforms.</p>
                                        <div class="icon-holder">
                                            <i class="bi-bell"></i>
                                        </div>
                                    </li>

                                    <li>
                                        <h4 class="text-white mb-3">SDK Integration</h4>
                                        <p class="text-white">Software Development Kits for deep platform integration and customized functionality.</p>
                                        <div class="icon-holder">
                                            <i class="bi-code-slash"></i>
                                        </div>
                                    </li>

                                    <li>
                                        <h4 class="text-white mb-3">Plugin System</h4>
                                        <p class="text-white">Modular plugins for extending functionality and integrating with third-party applications.</p>
                                        <div class="icon-holder">
                                            <i class="bi-puzzle"></i>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <section class="faq-section section-padding" id="section_4">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <h2 class="mb-4">Integration Features</h2>
                            <p class="mb-4">Powerful capabilities to enhance your data connectivity and management.</p>
                        </div>

                        <div class="clearfix"></div>

                        <div class="col-lg-6 col-12">
                            <div class="row">
                                <!-- Feature Cards -->
                                <div class="col-md-6 mb-4">
                                    <div class="integration-card">
                                        <div class="api-icon" style="background: linear-gradient(135deg, #ff6b6b, #ee5a24);">
                                            <i class="bi-shield-check"></i>
                                        </div>
                                        <h5>Secure Connection</h5>
                                        <p class="small text-muted">End-to-end encryption and secure authentication for all API connections.</p>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="integration-card">
                                        <div class="api-icon" style="background: linear-gradient(135deg, #00b09b, #96c93d);">
                                            <i class="bi-lightning-charge"></i>
                                        </div>
                                        <h5>Real-time Sync</h5>
                                        <p class="small text-muted">Instant data synchronization with real-time updates and webhook support.</p>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="integration-card">
                                        <div class="api-icon" style="background: linear-gradient(135deg, #80d0c7, #13547a);">
                                            <i class="bi-graph-up"></i>
                                        </div>
                                        <h5>Analytics</h5>
                                        <p class="small text-muted">Comprehensive monitoring and analytics for all your API connections.</p>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="integration-card">
                                        <div class="api-icon" style="background: linear-gradient(135deg, #ffd93d, #ff9a3d);">
                                            <i class="bi-arrow-repeat"></i>
                                        </div>
                                        <h5>Auto Recovery</h5>
                                        <p class="small text-muted">Automatic failure detection and recovery mechanisms for reliable connections.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5 col-12 m-auto">
                            <img src="images/api-integration.png" class="img-fluid" alt="API Integration" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        </div>
                    </div>
                </div>
            </section>

        </main>

        <footer class="site-footer section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-12 mb-4 pb-2">
                        <a class="navbar-brand mb-2" href="index.html">
                            <i class="bi-plug"></i>
                            <span>SDG Integrations</span>
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <h6 class="site-footer-title mb-3">Resources</h6>
                        <ul class="site-footer-links">
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">API Documentation</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Integration Guide</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Support</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                        <h6 class="site-footer-title mb-3">Contact</h6>
                        <p class="text-white d-flex mb-1">
                            <a href="tel: +1234567890" class="site-footer-link">+1 234 567 890</a>
                        </p>
                        <p class="text-white d-flex">
                            <a href="mailto:integrations@sdgtracker.com" class="site-footer-link">integrations@sdgtracker.com</a>
                        </p>
                    </div>

                    <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                        <p class="copyright-text mt-lg-5 mt-4">
                            Connecting your sustainability data, seamlessly.
                            <br><br>
                            &copy; 2024 SDG Integrations. All rights reserved.
                        </p>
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

        <script>
            // Animation for integration cards
            document.addEventListener('DOMContentLoaded', function() {
                // Animate cards on scroll
                const integrationCards = document.querySelectorAll('.integration-card');
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }
                    });
                });

                integrationCards.forEach(card => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.6s ease';
                    observer.observe(card);
                });

                // Status indicator animation
                const statusBadges = document.querySelectorAll('.status-badge');
                statusBadges.forEach(badge => {
                    if (badge.classList.contains('status-active')) {
                        badge.style.animation = 'pulse 2s infinite';
                    }
                });
            });

            // Add CSS animation for active status
            const style = document.createElement('style');
            style.textContent = `
                @keyframes pulse {
                    0% { transform: scale(1); }
                    50% { transform: scale(1.05); }
                    100% { transform: scale(1); }
                }
            `;
            document.head.appendChild(style);
            // Système de suggestions d'API
class APISuggestions {
    constructor() {
        this.suggestions = [];
        this.init();
    }

    init() {
        this.loadSuggestions();
        this.setupEventListeners();
    }

    loadSuggestions() {
        // Données des suggestions d'API (peut être remplacé par un appel API)
        this.suggestions = [
            {
                id: 1,
                name: "World Bank API",
                type: "REST API",
                description: "Access global development data, economic indicators, and poverty statistics for comprehensive SDG tracking.",
                icon: "bi-globe",
                category: "sdg",
                features: ["Real-time", "Free Tier", "Global Data"],
                popularity: 92,
                endpoints: ["/indicators", "/countries", "/poverty"]
            },
            {
                id: 2,
                name: "UN Data API",
                type: "REST API",
                description: "Official United Nations statistics covering all 17 SDGs with verified international data sources.",
                icon: "bi-database",
                category: "sdg",
                features: ["Official Data", "Multi-language", "Historical"],
                popularity: 88,
                endpoints: ["/sdg", "/countries", "/indicators"]
            },
            {
                id: 3,
                name: "WHO Health Data",
                type: "GraphQL API",
                description: "Global health statistics, pandemic monitoring, and public health indicators for SDG 3 targets.",
                icon: "bi-heart-pulse",
                category: "health",
                features: ["Health Data", "Real-time", "Global Coverage"],
                popularity: 85,
                endpoints: ["/health", "/pandemic", "/statistics"]
            },
            {
                id: 4,
                name: "Climate Data API",
                type: "REST API",
                description: "Environmental indicators, climate change data, and sustainability metrics for SDG 13 and related goals.",
                icon: "bi-cloud-sun",
                category: "environment",
                features: ["Environmental", "Real-time", "Forecasts"],
                popularity: 78,
                endpoints: ["/climate", "/emissions", "/sustainability"]
            },
            {
                id: 5,
                name: "Education Statistics",
                type: "REST API",
                description: "Global education indicators, literacy rates, and school enrollment data for SDG 4 monitoring.",
                icon: "bi-book",
                category: "education",
                features: ["Education Data", "Multi-level", "Historical"],
                popularity: 75,
                endpoints: ["/education", "/literacy", "/enrollment"]
            },
            {
                id: 6,
                name: "Financial Inclusion API",
                type: "Webhook",
                description: "Banking access metrics, financial service availability, and economic inclusion data for SDG targets.",
                icon: "bi-graph-up",
                category: "finance",
                features: ["Financial Data", "Real-time", "Multi-source"],
                popularity: 82,
                endpoints: ["/finance", "/inclusion", "/services"]
            }
        ];

        this.renderSuggestions();
    }

    renderSuggestions() {
        const container = document.getElementById('apiSuggestions');
        const template = document.getElementById('suggestionTemplate');
        
        if (!container || !template) return;

        container.innerHTML = '';

        this.suggestions.forEach((api, index) => {
            const clone = template.content.cloneNode(true);
            const card = clone.querySelector('.suggestion-card');
            
            // Remplir les données
            card.querySelector('.api-icon i').className = api.icon;
            card.querySelector('.api-name').textContent = api.name;
            card.querySelector('.api-type').textContent = api.type;
            card.querySelector('.api-description').textContent = api.description;
            card.querySelector('.popularity-score').textContent = api.popularity + '%';
            
            // Features
            const featuresContainer = card.querySelector('.api-features');
            featuresContainer.innerHTML = '';
            api.features.forEach(feature => {
                const badge = document.createElement('span');
                badge.className = 'feature-badge';
                badge.textContent = feature;
                featuresContainer.appendChild(badge);
            });
            
            // Style par catégorie
            if (api.category) {
                const icon = card.querySelector('.api-icon');
                icon.style.background = this.getCategoryGradient(api.category);
            }
            
            // Événements
            const quickAddBtn = card.querySelector('.btn-quick-add');
            const viewDetailsBtn = card.querySelector('.btn-view-details');
            
            quickAddBtn.addEventListener('click', () => this.quickAddAPI(api));
            viewDetailsBtn.addEventListener('click', () => this.viewDetails(api));
            
            container.appendChild(clone);
        });
    }

    getCategoryGradient(category) {
        const gradients = {
            'sdg': 'linear-gradient(135deg, #00b09b, #96c93d)',
            'finance': 'linear-gradient(135deg, #80d0c7, #13547a)',
            'health': 'linear-gradient(135deg, #ff6b6b, #ee5a24)',
            'education': 'linear-gradient(135deg, #ffd93d, #ff9a3d)',
            'environment': 'linear-gradient(135deg, #4facfe, #00f2fe)'
        };
        return gradients[category] || 'linear-gradient(135deg, #80d0c7, #13547a)';
    }

   quickAddAPI(api) {
    // Remplir automatiquement le formulaire d'ajout principal
    this.fillAddForm(api);
    
    // Afficher une notification
    this.showNotification("${api.name}" pre-filled in integration form!, 'info');
    
    // Fermer le modal de détails s'il est ouvert
    const detailsModal = document.getElementById('apiDetailsModal');
    if (detailsModal) {
        const modal = bootstrap.Modal.getInstance(detailsModal);
        if (modal) {
            modal.hide();
        }
    }
    
    // Ouvrir le modal d'ajout principal
    setTimeout(() => {
        $('#addIntegrationModal').modal('show');
    }, 500);
}

    fillAddForm(api) {
        // Remplir le formulaire avec les données de l'API
        document.getElementById('api_nom').value = api.name;
        document.getElementById('type_integration').value = this.mapTypeToForm(api.type);
        document.getElementById('description').value = api.description;
        
        // Définir des valeurs par défaut
        document.getElementById('user_id').value = 1; // ID utilisateur par défaut
        document.getElementById('date_integration').value = new Date().toISOString().split('T')[0];
        document.getElementById('status').value = 'pending';
    }

    mapTypeToForm(apiType) {
    const typeMap = {
        'REST API': 'api',
        'GraphQL API': 'api', 
        'Webhook': 'webhook',
        'SDK': 'sdk',
        'Plugin': 'plugin'
    };
    return typeMap[apiType] || 'api';
}

    viewDetails(api) {
        // Afficher les détails de l'API dans un modal
        this.showAPIDetails(api);
    }

    showAPIDetails(api) {
    const modalHtml = `
        <div class="modal fade" id="apiDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="${api.icon} me-2"></i>
                            ${api.name} - Details
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>API Information</h6>
                                <p><strong>Type:</strong> 
                                    <span class="badge bg-primary">${api.type}</span>
                                </p>
                                <p><strong>Category:</strong> 
                                    <span class="badge bg-success">${api.category.toUpperCase()}</span>
                                </p>
                                <p><strong>Popularity:</strong> 
                                    <span class="badge bg-warning">${api.popularity}%</span>
                                </p>
                                <p><strong>Status:</strong> 
                                    <span class="badge bg-info">Available</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6>Endpoints Available</h6>
                                <div class="endpoints-list">
                                    ${api.endpoints.map(endpoint => `
                                        <div class="endpoint-item">
                                            <code>${endpoint}</code>
                                            <small class="text-muted">GET</small>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h6>Description</h6>
                            <p class="api-full-description">${api.description}</p>
                        </div>
                        
                        <div class="mt-3">
                            <h6>Features</h6>
                            <div class="features-container">
                                ${api.features.map(feature => `
                                    <span class="feature-badge-detail">${feature}</span>
                                `).join('')}
                            </div>
                        </div>

                        <!-- Formulaire d'ajout intégré -->
                        <div class="integration-form mt-4 p-3 border rounded">
                            <h6>Add to Your Integrations</h6>
                            <form id="quickIntegrationForm">
                                <input type="hidden" name="suggested_api_id" value="${api.id}">
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">User ID *</label>
                                        <input type="number" class="form-control" name="user_id" value="1" required min="1">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Integration Date *</label>
                                        <input type="date" class="form-control" name="date_integration" value="${new Date().toISOString().split('T')[0]}" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Status *</label>
                                    <select class="form-select" name="status" required>
                                        <option value="active">Active</option>
                                        <option value="pending" selected>Pending</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Custom Description (Optional)</label>
                                    <textarea class="form-control" name="description" rows="3" placeholder="Add your custom notes...">${api.description}</textarea>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="enable_monitoring" id="enableMonitoring" checked>
                                    <label class="form-check-label" for="enableMonitoring">
                                        Enable real-time monitoring
                                    </label>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi-x-circle me-1"></i>Close
                        </button>
                        <button type="button" class="btn btn-outline-primary" onclick="apiSuggestions.quickAddAPI(${JSON.stringify(api).replace(/"/g, '&quot;')})">
                            <i class="bi-plus-circle me-1"></i>Quick Add
                        </button>
                        <button type="button" class="btn btn-primary" onclick="apiSuggestions.addToIntegrations(${JSON.stringify(api).replace(/"/g, '&quot;')})">
                            <i class="bi-check-circle me-1"></i>Add to Integrations
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Supprimer le modal existant s'il y en a un
    const existingModal = document.getElementById('apiDetailsModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Ajouter le nouveau modal au DOM
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    
    // Afficher le modal
    const modal = new bootstrap.Modal(document.getElementById('apiDetailsModal'));
    modal.show();
}

    showNotification(message, type = 'info') {
        // Créer une notification toast
        const toastHtml = `
            <div class="toast align-items-center text-bg-${type} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        const toastContainer = document.getElementById('toastContainer') || this.createToastContainer();
        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
        
        const toastElement = toastContainer.lastElementChild;
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
        
        // Supprimer le toast après fermeture
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
        return container;
    }

    setupEventListeners() {
        // Filtrer les suggestions par type
        document.addEventListener('input', (e) => {
            if (e.target.id === 'searchIntegration') {
                this.filterSuggestions(e.target.value);
            }
        });
    }

    filterSuggestions(query) {
        const cards = document.querySelectorAll('.suggestion-card');
        const searchTerm = query.toLowerCase();
        
        cards.forEach(card => {
            const apiName = card.querySelector('.api-name').textContent.toLowerCase();
            const apiDescription = card.querySelector('.api-description').textContent.toLowerCase();
            const apiType = card.querySelector('.api-type').textContent.toLowerCase();
            
            const matches = apiName.includes(searchTerm) || 
                          apiDescription.includes(searchTerm) || 
                          apiType.includes(searchTerm);
            
            card.parentElement.style.display = matches ? 'block' : 'none';
        });
    }

addToIntegrations(api) {
    // Récupérer les données du formulaire
    const form = document.getElementById('quickIntegrationForm');
    const formData = new FormData(form);
    
    // Valider le formulaire
    if (!this.validateIntegrationForm(formData)) {
        this.showNotification('Please fill all required fields correctly', 'warning');
        return;
    }
    
    // Préparer les données pour l'ajout
    const integrationData = {
        user_id: parseInt(formData.get('user_id')),
        api_nom: api.name,
        type_integration: this.mapTypeToForm(api.type),
        date_integration: formData.get('date_integration'),
        status: formData.get('status'),
        description: formData.get('description') || api.description
    };
    
    // Afficher un indicateur de chargement
    const addButton = document.querySelector('#apiDetailsModal .btn-primary');
    const originalText = addButton.innerHTML;
    addButton.innerHTML = '<i class="bi-arrow-repeat spinner"></i> Adding...';
    addButton.disabled = true;
    
    // Envoyer la requête AJAX
    this.sendIntegrationRequest(integrationData)
        .then(result => {
            if (result.success) {
                this.showNotification(result.message, 'success');
                
                // Fermer le modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('apiDetailsModal'));
                modal.hide();
                
                // Option 1: Rediriger vers la page d'administration
                setTimeout(() => {
                    window.location.href = 'listintegration.php?success=added';
                }, 1000);
                
            } else {
                throw new Error(result.message);
            }
        })
        .catch(error => {
            console.error('Integration error:', error);
            this.showNotification(error.message, 'error');
        })
        .finally(() => {
            // Restaurer le bouton
            addButton.innerHTML = originalText;
            addButton.disabled = false;
        });
}

validateIntegrationForm(formData) {
    const userId = formData.get('user_id');
    const date = formData.get('date_integration');
    const status = formData.get('status');
    
    if (!userId || userId < 1) {
        this.highlightField('user_id', 'Please enter a valid User ID');
        return false;
    }
    
    if (!date) {
        this.highlightField('date_integration', 'Please select a date');
        return false;
    }
    
    if (!status) {
        this.highlightField('status', 'Please select a status');
        return false;
    }
    
    return true;
}

highlightField(fieldName, message) {
    const field = document.querySelector([name="${fieldName}"]);
    if (field) {
        field.classList.add('is-invalid');
        
        // Ajouter le message d'erreur
        let errorDiv = field.parentNode.querySelector('.invalid-feedback');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            field.parentNode.appendChild(errorDiv);
        }
        errorDiv.textContent = message;
    }
}

async sendIntegrationRequest(integrationData) {
    try {
        const response = await fetch('../../controller/integrationController.php?action=add_integration_ajax', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(integrationData)
        });
        
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        
        const result = await response.json();
        
        if (result.success) {
            return result;
        } else {
            throw new Error(result.message);
        }
        
    } catch (error) {
        console.error('Request failed:', error);
        throw new Error('Failed to connect to server: ' + error.message);
    }
}
}

// Initialiser le système de suggestions
const apiSuggestions = new APISuggestions();
        </script>

    </body>
</html>