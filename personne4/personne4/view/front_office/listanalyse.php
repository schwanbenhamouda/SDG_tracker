<?php
require_once __DIR__ . '/../../controller/analysesController.php';

// Instanciation du controller
$analyticsC = new AnalyticsC();

// Récupérer toutes les analyses
$analytics = $analyticsC->getAllAnalyses();

// Récupérer les statistiques globales
$globalStats = $analyticsC->getGlobalStats();
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>SDG Tracker - Analytics Dashboard</title>

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
                        
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">
        <link href="css/templatemo-topic-listing.css" rel="stylesheet">

        <style>
            .stats-card {
                background: linear-gradient(135deg, #80d0c7 0%, #13547a 100%);
                color: white;
                border-radius: 15px;
                padding: 30px;
                margin-bottom: 30px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            }
            
            .metric-card {
                background: white;
                border-radius: 12px;
                padding: 25px;
                margin-bottom: 25px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                border-left: 5px solid #80d0c7;
                transition: transform 0.3s ease;
            }
            
            .metric-card:hover {
                transform: translateY(-5px);
            }
            
            .metric-value {
                font-size: 2.5rem;
                font-weight: 700;
                color: #2c3e50;
                margin-bottom: 0;
            }
            
            .metric-label {
                font-size: 0.9rem;
                color: #7f8c8d;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            
            .eco-badge {
                background: linear-gradient(45deg, #00b09b, #96c93d);
                color: white;
                padding: 8px 15px;
                border-radius: 20px;
                font-size: 0.8rem;
                font-weight: 600;
            }
            
            .analysis-card {
                background: white;
                border-radius: 12px;
                padding: 20px;
                margin-bottom: 20px;
                box-shadow: 0 3px 10px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
            }
            
            .analysis-card:hover {
                box-shadow: 0 5px 20px rgba(0,0,0,0.15);
                transform: translateY(-2px);
            }
            
            .impact-number {
                font-size: 1.8rem;
                font-weight: 700;
                color: #27ae60;
            }
            
            .impact-label {
                font-size: 0.8rem;
                color: #7f8c8d;
                text-transform: uppercase;
            }
            
            .user-avatar {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                background: linear-gradient(45deg, #80d0c7, #764ba2);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: bold;
                font-size: 1.2rem;
            }
        </style>
    </head>
    
    <body id="top">

        <main>

            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="../../../../../SDG Tracker/View/FrontOffice/index.php">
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
                                <a class="nav-link click-scroll" href="#section_2">Analytics</a>
                            </li>
    
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_3">Impact</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_4">Statistics</a>
                            </li>
                        </ul>

                        <div class="d-none d-lg-block">
                            <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
                        </div>
                    </div>
                </div>
            </nav>
            

            <section class="hero-section d-flex justify-content-center align-items-center" id="section_1" style="background: linear-gradient(135deg, #80d0c7 0%, #13547a100%);">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-12 mx-auto">
                            <h1 class="text-white text-center">Sustainable Development Analytics</h1>
                            <h6 class="text-center text-white-50">Track your environmental impact and sustainability progress</h6>

                            <!-- Stats Overview -->
                            <div class="row mt-5">
                                <div class="col-md-4 text-center">
                                    <h2 class="text-white display-4"><?= number_format($globalStats['total_co2'] ?? 0, 1) ?></h2>
                                    <p class="text-white-50">kg CO2 Saved</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h2 class="text-white display-4"><?= number_format($globalStats['total_eau'] ?? 0, 1) ?></h2>
                                    <p class="text-white-50">Liters Water Saved</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h2 class="text-white display-4"><?= number_format($globalStats['total_energie'] ?? 0, 1) ?></h2>
                                    <p class="text-white-50">kWh Energy Saved</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <section class="explore-section section-padding" id="section_2">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="mb-4">Environmental Impact Analytics</h2>
                            <p class="mb-5">Detailed analysis of your sustainability efforts and environmental savings</p>
                        </div>
                    </div>

                    <!-- Analytics Grid -->
                    <div class="row">
                        <?php if (empty($analytics)): ?>
                            <div class="col-12 text-center">
                                <div class="alert alert-info">
                                    <i class="bi-info-circle me-2"></i>
                                    No analytics data available yet. Start tracking your environmental impact!
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($analytics as $analytic): ?>
                                <div class="col-lg-6 col-md-6 col-12 mb-4">
                                    <div class="analysis-card">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="user-avatar me-3">
                                                U<?= $analytic->getUserId() ?>
                                            </div>
                                            <div>
                                                <h5 class="mb-1">User #<?= $analytic->getUserId() ?></h5>
                                                <p class="text-muted mb-0">
                                                    <i class="bi-calendar me-1"></i>
                                                    <?= date('M j, Y', strtotime($analytic->getDateAnalyse())) ?>
                                                </p>
                                            </div>
                                            <span class="eco-badge ms-auto">Eco Impact</span>
                                        </div>

                                        <div class="row text-center">
                                            <div class="col-4">
                                                <div class="impact-number"><?= number_format($analytic->getCo2Economized(), 1) ?></div>
                                                <div class="impact-label">CO2 kg</div>
                                            </div>
                                            <div class="col-4">
                                                <div class="impact-number"><?= number_format($analytic->getEauEconomized(), 1) ?></div>
                                                <div class="impact-label">Water L</div>
                                            </div>
                                            <div class="col-4">
                                                <div class="impact-number"><?= number_format($analytic->getEnergieEconomized(), 1) ?></div>
                                                <div class="impact-label">Energy kWh</div>
                                            </div>
                                        </div>

                                        <div class="progress mt-3" style="height: 8px;">
                                            <?php
                                            $totalImpact = $analytic->getCo2Economized() + $analytic->getEauEconomized()/100 + $analytic->getEnergieEconomized();
                                            $progress = min(100, ($totalImpact / 50) * 100); // Normalize for progress bar
                                            ?>
                                            <div class="progress-bar" role="progressbar" style="width: <?= $progress ?>%; background: linear-gradient(45deg, #00b09b, #96c93d);" 
                                                 aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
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
                            <h2 class="text-white mb-4">Environmental Impact Timeline</h2>
                        </div>

                        <div class="col-lg-10 col-12 mx-auto">
                            <div class="timeline-container">
                                <ul class="vertical-scrollable-timeline" id="vertical-scrollable-timeline">
                                    <div class="list-progress">
                                        <div class="inner"></div>
                                    </div>

                                    <li>
                                        <h4 class="text-white mb-3">CO2 Reduction</h4>
                                        <p class="text-white">Significant decrease in carbon footprint through sustainable practices and energy-efficient solutions.</p>
                                        <div class="icon-holder">
                                            <i class="bi-cloud-sun"></i>
                                        </div>
                                    </li>
                                    
                                    <li>
                                        <h4 class="text-white mb-3">Water Conservation</h4>
                                        <p class="text-white">Efficient water management leading to substantial savings in water consumption across all operations.</p>
                                        <div class="icon-holder">
                                            <i class="bi-droplet"></i>
                                        </div>
                                    </li>

                                    <li>
                                        <h4 class="text-white mb-3">Energy Efficiency</h4>
                                        <p class="text-white">Implementation of renewable energy sources and optimized consumption patterns for maximum efficiency.</p>
                                        <div class="icon-holder">
                                            <i class="bi-lightning-charge"></i>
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
                            <h2 class="mb-4">Sustainability Statistics</h2>
                            <p class="mb-4">Comprehensive overview of environmental impact metrics and achievements.</p>
                        </div>

                        <div class="clearfix"></div>

                        <div class="col-lg-6 col-12">
                            <div class="row">
                                <!-- CO2 Statistics -->
                                <div class="col-md-6 mb-4">
                                    <div class="metric-card">
                                        <div class="metric-value text-success"><?= number_format($globalStats['total_co2'] ?? 0, 1) ?></div>
                                        <div class="metric-label">Total CO2 Saved (kg)</div>
                                        <div class="mt-2">
                                            <small class="text-muted">Equivalent to <?= round(($globalStats['total_co2'] ?? 0) / 21, 1) ?> trees planted</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Water Statistics -->
                                <div class="col-md-6 mb-4">
                                    <div class="metric-card">
                                        <div class="metric-value text-info"><?= number_format($globalStats['total_eau'] ?? 0, 1) ?></div>
                                        <div class="metric-label">Water Conserved (L)</div>
                                        <div class="mt-2">
                                            <small class="text-muted">Enough for <?= round(($globalStats['total_eau'] ?? 0) / 150, 0) ?> people daily</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Energy Statistics -->
                                <div class="col-md-6 mb-4">
                                    <div class="metric-card">
                                        <div class="metric-value text-warning"><?= number_format($globalStats['total_energie'] ?? 0, 1) ?></div>
                                        <div class="metric-label">Energy Saved (kWh)</div>
                                        <div class="mt-2">
                                            <small class="text-muted">Powering <?= round(($globalStats['total_energie'] ?? 0) / 300, 1) ?> homes monthly</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Total Analyses -->
                                <div class="col-md-6 mb-4">
                                    <div class="metric-card">
                                        <div class="metric-value text-primary"><?= $globalStats['total_analyses'] ?? 0 ?></div>
                                        <div class="metric-label">Total Analyses</div>
                                        <div class="mt-2">
                                            <small class="text-muted">Tracking sustainability progress</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5 col-12 m-auto">
                            <img src="images/eco-graph.png" class="img-fluid" alt="Eco Analytics" style="border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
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
                            <i class="bi-globe"></i>
                            <span>SDG Tracker</span>
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <h6 class="site-footer-title mb-3">Resources</h6>
                        <ul class="site-footer-links">
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Analytics</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Sustainability</a>
                            </li>
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Impact Reports</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                        <h6 class="site-footer-title mb-3">Contact</h6>
                        <p class="text-white d-flex mb-1">
                            <a href="tel: +1234567890" class="site-footer-link">+1 234 567 890</a>
                        </p>
                        <p class="text-white d-flex">
                            <a href="mailto:eco@sdgtracker.com" class="site-footer-link">eco@sdgtracker.com</a>
                        </p>
                    </div>

                    <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                        <p class="copyright-text mt-lg-5 mt-4">
                            Making the world greener, one analysis at a time.
                            <br><br>
                            &copy; 2024 SDG Tracker. All rights reserved.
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
            // Animation for metrics
            document.addEventListener('DOMContentLoaded', function() {
                // Animate metric cards on scroll
                const metricCards = document.querySelectorAll('.metric-card');
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }
                    });
                });

                metricCards.forEach(card => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.6s ease';
                    observer.observe(card);
                });
            });
        </script>

    </body>
</html>s