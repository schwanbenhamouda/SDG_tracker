<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SDG Tracker - Analytics Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .chart-container {
            position: relative;
            height: 300px;
        }
        .stats-card {
            border-left: 4px solid #4e73df;
        }
        .stats-card.success {
            border-left-color: #1cc88a;
        }
        .stats-card.warning {
            border-left-color: #f6c23e;
        }
        .stats-card.info {
            border-left-color: #36b9cc;
        }
        .sdg-color-badge {
            display: inline-block;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            margin-right: 8px;
            vertical-align: middle;
        }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-globe-americas"></i>
                </div>
                <div class="sidebar-brand-text mx-2">SDG Tracker</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Interface
            </div>

            <!-- Nav Item - categories -->
            <li class="nav-item">
                <a class="nav-link" href="list_categories.php">
                    <i class="fas fa-fw fa-tags"></i>
                    <span>Categories</span></a>
            </li>

            <!-- Nav Item - Actions -->
            <li class="nav-item">
                <a class="nav-link" href="list_actions.php">
                    <i class="fas fa-fw fa-tasks"></i>
                    <span>Actions</span></a>
            </li>
             <!-- Nav Item - SDGs -->
            <li class="nav-item">
                <a class="nav-link" href="list_sdgs.php">
                    <i class="fas fa-fw fa-globe"></i>
                    <span>SDGs</span></a>
            </li>

            <!-- Nav Item - Actions -->
            <li class="nav-item">
                <a class="nav-link" href="list_action_sdg_mappings.php">
                    <i class="fas fa-fw fa-link"></i>
                    <span>Action SDG Mappings</span></a>
            </li>
        
            <!-- Nav Item - Charts -->
             <li class="nav-item active">
                <a class="nav-link" href="charts.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Analytics</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search analytics..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">SDG Analytics Dashboard</h1>
                    <p class="mb-4">Comprehensive analytics and visualization of Sustainable Development Goals data and relationships.</p>

                    <!-- Statistics Cards -->
                    <div class="row">
                        <!-- Total Actions Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2 stats-card">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Actions</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalActions">
                                                <?php
                                                require_once '../../Controller/ActionController.php';
                                                $actionController = new ActionController();
                                                $actions = $actionController->getAllActions();
                                                echo count($actions);
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Categories Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2 stats-card success">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Categories</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalCategories">
                                                <?php
                                                require_once '../../Controller/ActionCategoryController.php';
                                                $categoryController = new ActionCategoryController();
                                                $categories = $categoryController->getAllCategories();
                                                echo count($categories);
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total SDGs Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2 stats-card info">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                SDGs</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalSdgs">
                                                <?php
                                                require_once '../../Controller/SdgsController.php';
                                                $sdgsController = new SdgsController();
                                                $sdgs = $sdgsController->getAllSdgs();
                                                echo count($sdgs);
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-globe fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Mappings Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2 stats-card warning">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Action-SDG Mappings</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalMappings">
                                                <?php
                                                require_once '../../Controller/ActionSdgMappingController.php';
                                                $mappingController = new ActionSdgMappingController();
                                                $mappings = $mappingController->getAllMappings();
                                                echo count($mappings);
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-link fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <div class="col-xl-8 col-lg-7">

                            <!-- Actions by Category Chart -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Actions Distribution by Category</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="actionsByCategoryChart"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- SDG Impact Distribution Chart -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">SDG Impact Distribution</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="sdgImpactChart"></canvas>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Pie Charts -->
                        <div class="col-xl-4 col-lg-5">
                            <!-- Category Distribution -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Category Distribution</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="categoryDistributionChart"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Top SDGs -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Top SDGs by Action Count</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="topSdgsChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Charts Row -->
                    <div class="row">
                        <!-- Environmental Impact Chart -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Environmental Impact Summary</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="environmentalImpactChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Impact Weight Distribution -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Impact Weight Distribution</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="impactWeightChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; SDG Tracker 2024</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script>
        // Global variables to store chart data
        let charts = {};

        // Get chart data from PHP
        function getChartDataFromPHP() {
            return {
                actions: <?php
                    $actionsData = [];
                    foreach ($actions as $action) {
                        $actionsData[] = [
                            'id' => $action->getId(),
                            'name' => $action->getName(),
                            'description' => $action->getDescription(),
                            'category_id' => $action->getCategoryId(),
                            'points_value' => $action->getPointsValue(),
                            'co2_saved_kg' => $action->getCo2SavedKg(),
                            'water_saved_liters' => $action->getWaterSavedLiters(),
                            'energy_saved_kwh' => $action->getEnergySavedKwh()
                        ];
                    }
                    echo json_encode($actionsData);
                ?>,
                categories: <?php
                    $categoriesData = [];
                    foreach ($categories as $category) {
                        $categoriesData[] = [
                            'id' => $category->getId(),
                            'name' => $category->getName(),
                            'description' => $category->getDescription()
                        ];
                    }
                    echo json_encode($categoriesData);
                ?>,
                sdgs: <?php
                    $sdgsData = [];
                    foreach ($sdgs as $sdg) {
                        $sdgsData[] = [
                            'id' => $sdg->getId(),
                            'sdg_number' => $sdg->getSdgNumber(),
                            'title' => $sdg->getTitle(),
                            'description' => $sdg->getDescription(),
                            'color_hex' => $sdg->getColorHex()
                        ];
                    }
                    echo json_encode($sdgsData);
                ?>,
                mappings: <?php
                    $mappingsData = [];
                    foreach ($mappings as $mappingData) {
                        $mapping = $mappingData['mapping'];
                        $mappingsData[] = [
                            'id' => $mapping->getId(),
                            'action_id' => $mapping->getActionId(),
                            'sdg_id' => $mapping->getSdgId(),
                            'impact_weight' => $mapping->getImpactWeight(),
                            'action_name' => $mappingData['action_name'],
                            'sdg_title' => $mappingData['sdg_title'],
                            'sdg_color' => $mappingData['sdg_color']
                        ];
                    }
                    echo json_encode($mappingsData);
                ?>
            };
        }

        // Process data for charts
        function processChartData(data) {
            const processed = {};

            // Actions by Category
            processed.actionsByCategory = {
                labels: data.categories.map(cat => cat.name),
                datasets: [{
                    label: 'Number of Actions',
                    data: data.categories.map(cat => 
                        data.actions.filter(action => action.category_id === cat.id).length
                    ),
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'],
                    borderColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'],
                    borderWidth: 1
                }]
            };

            // Category Distribution (Pie)
            processed.categoryDistribution = {
                labels: data.categories.map(cat => cat.name),
                datasets: [{
                    data: data.categories.map(cat => 
                        data.actions.filter(action => action.category_id === cat.id).length
                    ),
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'],
                    hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf', '#f4b619', '#e02d1b']
                }]
            };

            // SDG Impact Distribution
            const sdgActionCounts = {};
            data.mappings.forEach(mapping => {
                const sdg = data.sdgs.find(s => s.id === mapping.sdg_id);
                if (sdg) {
                    const sdgKey = `SDG ${sdg.sdg_number}`;
                    if (!sdgActionCounts[sdgKey]) {
                        sdgActionCounts[sdgKey] = {
                            count: 0,
                            color: sdg.color_hex
                        };
                    }
                    sdgActionCounts[sdgKey].count++;
                }
            });

            const sdgLabels = Object.keys(sdgActionCounts);
            processed.sdgImpact = {
                labels: sdgLabels,
                datasets: [{
                    label: 'Number of Actions',
                    data: sdgLabels.map(label => sdgActionCounts[label].count),
                    backgroundColor: sdgLabels.map(label => sdgActionCounts[label].color),
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            };

            // Top SDGs (Pie) - Show all SDGs with actions
            const sdgEntries = Object.entries(sdgActionCounts)
                .sort((a, b) => b[1].count - a[1].count);

            processed.topSdgs = {
                labels: sdgEntries.map(([label]) => label),
                datasets: [{
                    data: sdgEntries.map(([, data]) => data.count),
                    backgroundColor: sdgEntries.map(([, data]) => data.color),
                    hoverBackgroundColor: sdgEntries.map(([, data]) => data.color)
                }]
            };

            // Environmental Impact
            const environmentalData = {
                labels: ['CO₂ Saved (kg)', 'Water Saved (L)', 'Energy Saved (kWh)', 'Total Points'],
                datasets: [{
                    label: 'Total Impact',
                    data: [
                        data.actions.reduce((sum, action) => sum + (action.co2_saved_kg || 0), 0),
                        data.actions.reduce((sum, action) => sum + (action.water_saved_liters || 0), 0),
                        data.actions.reduce((sum, action) => sum + (action.energy_saved_kwh || 0), 0),
                        data.actions.reduce((sum, action) => sum + (action.points_value || 0), 0)
                    ],
                    backgroundColor: ['#e74a3b', '#36b9cc', '#f6c23e', '#1cc88a'],
                    borderColor: ['#e74a3b', '#36b9cc', '#f6c23e', '#1cc88a'],
                    borderWidth: 1
                }]
            };
            processed.environmentalImpact = environmentalData;

            // Impact Weight Distribution
            const impactWeights = data.mappings.map(mapping => mapping.impact_weight);
            const weightRanges = {
                '0.1-0.5': impactWeights.filter(w => w >= 0.1 && w <= 0.5).length,
                '0.6-1.0': impactWeights.filter(w => w > 0.5 && w <= 1.0).length,
                '1.1-1.5': impactWeights.filter(w => w > 1.0 && w <= 1.5).length,
                '1.6-2.0': impactWeights.filter(w => w > 1.5 && w <= 2.0).length
            };

            processed.impactWeight = {
                labels: Object.keys(weightRanges),
                datasets: [{
                    label: 'Number of Mappings',
                    data: Object.values(weightRanges),
                    backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e', '#e74a3b'],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            };

            return processed;
        }

        // Initialize charts
        function initializeCharts() {
            const chartData = processChartData(getChartDataFromPHP());

            // Actions by Category Chart (Bar)
            const actionsByCategoryCtx = document.getElementById('actionsByCategoryChart');
            if (actionsByCategoryCtx) {
                charts.actionsByCategory = new Chart(actionsByCategoryCtx, {
                    type: 'bar',
                    data: chartData.actionsByCategory,
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            // Category Distribution Chart (Pie)
            const categoryDistributionCtx = document.getElementById('categoryDistributionChart');
            if (categoryDistributionCtx) {
                charts.categoryDistribution = new Chart(categoryDistributionCtx, {
                    type: 'pie',
                    data: chartData.categoryDistribution,
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            // SDG Impact Chart (Bar)
            const sdgImpactCtx = document.getElementById('sdgImpactChart');
            if (sdgImpactCtx) {
                charts.sdgImpact = new Chart(sdgImpactCtx, {
                    type: 'bar',
                    data: chartData.sdgImpact,
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            // Top SDGs Chart (Doughnut)
            const topSdgsCtx = document.getElementById('topSdgsChart');
            if (topSdgsCtx) {
                charts.topSdgs = new Chart(topSdgsCtx, {
                    type: 'doughnut',
                    data: chartData.topSdgs,
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        cutout: '50%',
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            // Environmental Impact Chart (Bar)
            const environmentalImpactCtx = document.getElementById('environmentalImpactChart');
            if (environmentalImpactCtx) {
                charts.environmentalImpact = new Chart(environmentalImpactCtx, {
                    type: 'bar',
                    data: chartData.environmentalImpact,
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            // Impact Weight Chart (Bar)
            const impactWeightCtx = document.getElementById('impactWeightChart');
            if (impactWeightCtx) {
                charts.impactWeight = new Chart(impactWeightCtx, {
                    type: 'bar',
                    data: chartData.impactWeight,
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }
        }

        // Refresh data function
        function refreshData() {
            // Destroy existing charts
            Object.values(charts).forEach(chart => {
                if (chart) {
                    chart.destroy();
                }
            });
            
            // Reinitialize charts with current data
            initializeCharts();
            
            // Show refresh notification
            const notification = document.createElement('div');
            notification.className = 'alert alert-success alert-dismissible fade show';
            notification.innerHTML = `
                <strong>Data Refreshed!</strong> Charts updated with latest data.
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            `;
            
            const container = document.querySelector('.container-fluid');
            if (container) {
                container.insertBefore(notification, container.firstChild);
                
                // Auto remove after 3 seconds
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 3000);
            }
        }

        // Main initialization
        document.addEventListener('DOMContentLoaded', function() {
            initializeCharts();
            
            // Add refresh button functionality
            const refreshButton = document.createElement('button');
            refreshButton.className = 'btn btn-primary btn-sm';
            refreshButton.innerHTML = '<i class="fas fa-sync-alt"></i> Refresh Charts';
            refreshButton.onclick = refreshData;
            
            const pageHeading = document.querySelector('.d-sm-flex.align-items-center.justify-content-between.mb-4');
            if (pageHeading) {
                const existingButton = pageHeading.querySelector('button');
                if (!existingButton) {
                    pageHeading.appendChild(refreshButton);
                }
            }
        });
    </script>

</body>
</html>