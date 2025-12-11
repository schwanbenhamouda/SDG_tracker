<?php
require_once __DIR__ . '/../../controller/analysesController.php';


// Instanciation du controller
$analyticsC = new AnalyticsC();

// Variables pour les messages
$successMessage = '';
$errorMessage = '';

// Récupérer le terme de recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Gérer les opérations CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // AJOUT d'analyse
    if (isset($_POST['analytics_type']) && $_POST['analytics_type'] === 'add_analytics') {
        $user_id = (int)$_POST['user_id'];
        $co2_economized = (float)$_POST['co2_economized'];
        $eau_economized = (float)$_POST['eau_economized'];
        $energie_economized = (float)$_POST['energie_economized'];
        $date_analyse = trim($_POST['date_analyse']);
        
        // Vérifier si l'analyse existe déjà pour cet utilisateur et cette date
        $allAnalytics = $analyticsC->getAllAnalyses();
        $analyticsExists = false;
        
        foreach ($allAnalytics as $existingAnalytics) {
            if ($existingAnalytics->getUserId() === $user_id && 
                $existingAnalytics->getDateAnalyse() === $date_analyse) {
                $analyticsExists = true;
                break;
            }
        }
        
        if ($analyticsExists) {
            $errorMessage = 'Analytics for this user and date already exists!';
        } else {
            // Create analytics object and add it
            $analytics = new Analytics();
            $analytics->setId(0);
            $analytics->setUserId($user_id);
            $analytics->setCo2Economized($co2_economized);
            $analytics->setEauEconomized($eau_economized);
            $analytics->setEnergieEconomized($energie_economized);
            $analytics->setDateAnalyse($date_analyse);
            
            if ($analyticsC->addAnalyses($analytics)) {
                $successMessage = 'added';
            } else {
                $errorMessage = 'Failed to add analytics!';
            }
        }
    }
    
    // MISE À JOUR d'analyse
    if (isset($_POST['analytics_type']) && $_POST['analytics_type'] === 'update_analytics') {
        $id = (int)$_POST['id'];
        $user_id = (int)$_POST['user_id'];
        $co2_economized = (float)$_POST['co2_economized'];
        $eau_economized = (float)$_POST['eau_economized'];
        $energie_economized = (float)$_POST['energie_economized'];
        $date_analyse = trim($_POST['date_analyse']);
        
        // Vérifier si l'analyse existe déjà (excluant l'actuelle)
        $allAnalytics = $analyticsC->getAllAnalyses();
        $analyticsExists = false;
        
        foreach ($allAnalytics as $existingAnalytics) {
            if ($existingAnalytics->getUserId() === $user_id && 
                $existingAnalytics->getDateAnalyse() === $date_analyse &&
                $existingAnalytics->getId() != $id) {
                $analyticsExists = true;
                break;
            }
        }
        
        if ($analyticsExists) {
            $errorMessage = 'Analytics for this user and date already exists!';
        } else {
            // Create analytics object and update it
            $analytics = new Analytics();
            $analytics->setId($id);
            $analytics->setUserId($user_id);
            $analytics->setCo2Economized($co2_economized);
            $analytics->setEauEconomized($eau_economized);
            $analytics->setEnergieEconomized($energie_economized);
            $analytics->setDateAnalyse($date_analyse);
            
            if ($analyticsC->updateAnalyses($analytics)) {
                $successMessage = 'updated';
            } else {
                $errorMessage = 'Failed to update analytics!';
            }
        }
    }
    
    // SUPPRESSION d'analyse
    if (isset($_POST['analytics_type']) && $_POST['analytics_type'] === 'delete_analytics') {
        $id = (int)$_POST['id'];
        
        // Get analytics details before deletion for the message
        $analytics = $analyticsC->getAnalysesById($id);
        $analyticsInfo = $analytics ? 'Analysis #' . $analytics->getId() : 'Unknown Analysis';
        
        if ($analyticsC->deleteAnalyse($id)) {
            $successMessage = 'deleted';
        } else {
            $errorMessage = 'Cannot delete analysis "' . $analyticsInfo . '"!';
        }
    }
}

// Récupérer toutes les analyses
$analytics = $analyticsC->getAllAnalyses();

// Redirection pour éviter la resoumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $params = [];
    if (!empty($search)) {
        $params['search'] = $search;
    }
    if (!empty($successMessage)) {
        $params['success'] = $successMessage;
    }
    if (!empty($errorMessage)) {
        // Store the error message in session instead of URL to avoid encoding issues
        session_start();
        $_SESSION['error_message'] = $errorMessage;
        // Store form data to repopulate forms
        $_SESSION['form_data'] = $_POST;
    }
    
    $queryString = !empty($params) ? '?' . http_build_query($params) : '';
    header('Location: listanalyse.php' . $queryString);
    exit();
}

// Récupérer les messages
$success = isset($_GET['success']) ? $_GET['success'] : '';

// Get error message from session if it exists
session_start();
$error = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
$formData = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : null;

// Clear the error message from session after reading it
if (isset($_SESSION['error_message'])) {
    unset($_SESSION['error_message']);
}
if (isset($_SESSION['form_data'])) {
    unset($_SESSION['form_data']);
}
session_write_close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SDG Tracker Admin - Analytics</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .positive-value {
            color: #28a745;
            font-weight: bold;
        }
        .negative-value {
            color: #dc3545;
            font-weight: bold;
        }
        .badge-metric {
            font-size: 0.8rem;
            padding: 0.3em 0.6em;
        }
        /* Styles pour la recherche et l'export */
        .search-box {
            position: relative;
        }

        .search-box .form-control {
            padding-right: 40px;
        }

        .search-box::after {
            content: '\f002';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .export-buttons {
            display: flex;
            gap: 10px;
        }

        .export-buttons .btn {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .export-buttons {
                flex-direction: column;
                width: 100%;
            }
            
            .export-buttons .btn {
                justify-content: center;
            }
            
            .search-box {
                margin-top: 15px;
                width: 100%;
            }
        }

        /* Amélioration du tableau */
        #analyticsTable th {
            position: sticky;
            top: 0;
            background: #f8f9fa;
            z-index: 10;
        }

        #analyticsTable tr {
            transition: all 0.3s ease;
        }

        #analyticsTable tr:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }

        /* Badges pour les métriques */
        .metric-badge {
            font-size: 0.75rem;
            padding: 0.25em 0.6em;
        }

        .badge-co2 { background-color: #1cc88a; color: white; }
        .badge-water { background-color: #36b9cc; color: white; }
        .badge-energy { background-color: #f6c23e; color: white; }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include 'topbar.php'; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Add Analytics Button -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Analytics</h1>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addAnalyticsModal">
                            <i class="fas fa-plus"></i> Add New Analysis
                        </button>
                    </div>

                    <!-- Analytics Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">All Analytics</h6>
                            <div class="d-flex align-items-center">
                            <!-- Champ de recherche -->
                            <div class="search-box mr-3" style="max-width: 250px;">
                                <input type="text" id="searchAnalyses" class="form-control" 
                                    placeholder="Search analyses...">
                            </div>
                            <!-- ✅ Boutons d'export -->
                            <div class="btn-group">
                                <button type="button" class="btn btn-success btn-sm" onclick="exportToExcel()" title="Export to Excel">
                                    <i class="fas fa-file-excel"></i> Excel
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" onclick="exportToPDF()" title="Export to PDF">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </button>
                            </div>
                        </div>
                    </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>User ID</th>
                                            <th>CO2 Economized (kg)</th>
                                            <th>Water Economized (L)</th>
                                            <th>Energy Economized (kWh)</th>
                                            <th>Analysis Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($analytics)): ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
                                                    <i class="fas fa-chart-bar fa-2x text-muted mb-2"></i><br>
                                                    No analytics available
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($analytics as $analytic): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($analytic->getId()); ?></td>
                                                    <td><?= htmlspecialchars($analytic->getUserId()); ?></td>
                                                    <td class="positive-value">
                                                        <?= htmlspecialchars(number_format($analytic->getCo2Economized(), 2)); ?> kg
                                                    </td>
                                                    <td class="positive-value">
                                                        <?= htmlspecialchars(number_format($analytic->getEauEconomized(), 2)); ?> L
                                                    </td>
                                                    <td class="positive-value">
                                                        <?= htmlspecialchars(number_format($analytic->getEnergieEconomized(), 2)); ?> kWh
                                                    </td>
                                                    <td><?= htmlspecialchars($analytic->getDateAnalyse()); ?></td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <!-- Edit Button -->
                                                            <button type="button" class="btn btn-primary btn-sm" 
                                                                    onclick="editAnalytics(<?= $analytic->getId(); ?>)"
                                                                    title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            
                                                            <!-- Delete Button -->
                                                            <button type="button" class="btn btn-danger btn-sm" 
                                                                    onclick="deleteAnalytics(<?= $analytic->getId(); ?>, 'Analysis #<?= $analytic->getId(); ?>')"
                                                                    title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Add Analytics Modal -->
                    <div class="modal fade" id="addAnalyticsModal" tabindex="-1" role="dialog" aria-labelledby="addAnalyticsModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addAnalyticsModalLabel">Add New Analysis</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addAnalyticsForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="analytics_type" value="add_analytics">
                                        <div class="form-group">
                                            <label for="user_id">User ID</label>
                                            <input type="number" class="form-control" id="user_id" name="user_id" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'add_analytics' && isset($formData['user_id'])) ? htmlspecialchars($formData['user_id']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="co2_economized">CO2 Economized (kg)</label>
                                            <input type="number" step="0.01" class="form-control" id="co2_economized" name="co2_economized" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'add_analytics' && isset($formData['co2_economized'])) ? htmlspecialchars($formData['co2_economized']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="eau_economized">Water Economized (L)</label>
                                            <input type="number" step="0.01" class="form-control" id="eau_economized" name="eau_economized" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'add_analytics' && isset($formData['eau_economized'])) ? htmlspecialchars($formData['eau_economized']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="energie_economized">Energy Economized (kWh)</label>
                                            <input type="number" step="0.01" class="form-control" id="energie_economized" name="energie_economized" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'add_analytics' && isset($formData['energie_economized'])) ? htmlspecialchars($formData['energie_economized']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="date_analyse">Analysis Date</label>
                                            <input type="date" class="form-control" id="date_analyse" name="date_analyse" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'add_analytics' && isset($formData['date_analyse'])) ? htmlspecialchars($formData['date_analyse']) : date('Y-m-d') ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Add Analysis</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Analytics Modal -->
                    <div class="modal fade" id="editAnalyticsModal" tabindex="-1" role="dialog" aria-labelledby="editAnalyticsModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editAnalyticsModalLabel">Edit Analysis</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="editAnalyticsForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="analytics_type" value="update_analytics">
                                        <input type="hidden" id="edit_id" name="id" value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'update_analytics' && isset($formData['id'])) ? htmlspecialchars($formData['id']) : '' ?>">
                                        <div class="form-group">
                                            <label for="edit_user_id">User ID</label>
                                            <input type="number" class="form-control" id="edit_user_id" name="user_id" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'update_analytics' && isset($formData['user_id'])) ? htmlspecialchars($formData['user_id']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_co2_economized">CO2 Economized (kg)</label>
                                            <input type="number" step="0.01" class="form-control" id="edit_co2_economized" name="co2_economized" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'update_analytics' && isset($formData['co2_economized'])) ? htmlspecialchars($formData['co2_economized']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_eau_economized">Water Economized (L)</label>
                                            <input type="number" step="0.01" class="form-control" id="edit_eau_economized" name="eau_economized" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'update_analytics' && isset($formData['eau_economized'])) ? htmlspecialchars($formData['eau_economized']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_energie_economized">Energy Economized (kWh)</label>
                                            <input type="number" step="0.01" class="form-control" id="edit_energie_economized" name="energie_economized" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'update_analytics' && isset($formData['energie_economized'])) ? htmlspecialchars($formData['energie_economized']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_date_analyse">Analysis Date</label>
                                            <input type="date" class="form-control" id="edit_date_analyse" name="date_analyse" required 
                                                   value="<?= (isset($formData['analytics_type']) && $formData['analytics_type'] === 'update_analytics' && isset($formData['date_analyse'])) ? htmlspecialchars($formData['date_analyse']) : '' ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update Analysis</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                    // Function to handle edit analytics
                    function editAnalytics(id) {
                        // Fetch analytics data via AJAX
                        fetch('../../controller/analysesController.php?action=get&id=' + id)
                            .then(response => response.json())
                            .then(data => {
                                if (data.error) {
                                    alert('Error: ' + data.error);
                                    return;
                                }
                                
                                // Populate the edit form
                                document.getElementById('edit_id').value = data.id;
                                document.getElementById('edit_user_id').value = data.user_id;
                                document.getElementById('edit_co2_economized').value = data.co2_economized;
                                document.getElementById('edit_eau_economized').value = data.eau_economized;
                                document.getElementById('edit_energie_economized').value = data.energie_economized;
                                document.getElementById('edit_date_analyse').value = data.date_analyse;
                                
                                // Show the edit modal
                                $('#editAnalyticsModal').modal('show');
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('An error occurred while fetching analytics data');
                            });
                    }

                    // Function to handle delete analytics
                    function deleteAnalytics(id, analyticsInfo) {
                        if (confirm('Are you sure you want to delete: "' + analyticsInfo + '"?')) {
                            // Create and submit delete form
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = 'listanalyse.php';
                            
                            const analyticsInput = document.createElement('input');
                            analyticsInput.type = 'hidden';
                            analyticsInput.name = 'analytics_type';
                            analyticsInput.value = 'delete_analytics';
                            
                            const idInput = document.createElement('input');
                            idInput.type = 'hidden';
                            idInput.name = 'id';
                            idInput.value = id;
                            
                            form.appendChild(analyticsInput);
                            form.appendChild(idInput);
                            document.body.appendChild(form);
                            form.submit();
                        }
                    }

                    // Handle success and error messages
                    document.addEventListener('DOMContentLoaded', function() {
                        const urlParams = new URLSearchParams(window.location.search);
                        const success = urlParams.get('success');
                        
                        if (success) {
                            switch(success) {
                                case 'added':
                                    alert('Analysis added successfully!');
                                    break;
                                case 'updated':
                                    alert('Analysis updated successfully!');
                                    break;
                                case 'deleted':
                                    alert('Analysis deleted successfully!');
                                    break;
                            }
                            // Remove parameters from URL
                            window.history.replaceState({}, document.title, window.location.pathname);
                        }
                        
                        // Error message is handled by PHP and passed directly to JavaScript
                        <?php if (!empty($error)): ?>
                            alert('<?= addslashes($error) ?>');
                            
                            // Auto-show the appropriate modal when there's an error
                            <?php if (isset($formData['analytics_type'])): ?>
                                <?php if ($formData['analytics_type'] === 'add_analytics'): ?>
                                    $('#addAnalyticsModal').modal('show');
                                <?php elseif ($formData['analytics_type'] === 'update_analytics'): ?>
                                    $('#editAnalyticsModal').modal('show');
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        // Auto-close modals if there were success messages
                        if (success) {
                            $('#addAnalyticsModal').modal('hide');
                            $('#editAnalyticsModal').modal('hide');
                            document.getElementById('addAnalyticsForm').reset();
                        }
                    });
    // === 🔍 RECHERCHE DYNAMIQUE ===
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchAnalytics');
    const tableBody = document.getElementById('analyticsTableBody');

    if (!searchInput || !tableBody) return;

    let searchTimeout;
    
    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.trim();
        clearTimeout(searchTimeout);
        
        searchTimeout = setTimeout(() => {
            if (query.length === 0) {
                window.location.href = 'listanalyse.php';
                return;
            }
            performSearch(query);
        }, 500);
    });

    function performSearch(query) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Searching analytics...</p>
                </td>
            </tr>`;

        fetch(../../controller/analysesController.php?action=search&q=${encodeURIComponent(query)})
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => renderSearchResults(data))
            .catch(error => {
                console.error('Search error:', error);
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center py-4 text-danger">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                            Error performing search
                        </td>
                    </tr>`;
            });
    }

    function renderSearchResults(data) {
        if (data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-search fa-2x text-muted mb-2"></i><br>
                        No analytics found matching your search
                    </td>
                </tr>`;
            return;
        }

        let html = '';
        data.forEach(analytic => {
            html += `
                <tr>
                    <td>${analytic.id}</td>
                    <td>${analytic.user_id}</td>
                    <td class="positive-value">${parseFloat(analytic.co2_economized).toFixed(2)} kg</td>
                    <td class="positive-value">${parseFloat(analytic.eau_economized).toFixed(2)} L</td>
                    <td class="positive-value">${parseFloat(analytic.energie_economized).toFixed(2)} kWh</td>
                    <td>${analytic.date_analyse}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-primary btn-sm" 
                                onclick="editAnalytics(${analytic.id})"
                                title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" 
                                onclick="deleteAnalytics(${analytic.id}, 'Analysis #${analytic.id}')"
                                title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>`;
        });
        
        tableBody.innerHTML = html;
    }
});

// === 📊 FONCTIONS D'EXPORT ===

// Export Excel
function exportToExcel() {
    const exportBtn = event.target;
    const originalText = exportBtn.innerHTML;
    exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Exporting...';
    exportBtn.disabled = true;

    try {
        // Rediriger vers l'endpoint d'export Excel
        window.location.href = '../../controller/analysesController.php?action=export_excel';
        
        // Restaurer le bouton après un délai
        setTimeout(() => {
            exportBtn.innerHTML = originalText;
            exportBtn.disabled = false;
            showNotification('Excel file downloaded successfully!', 'success');
        }, 2000);
        
    } catch (error) {
        console.error('Excel export error:', error);
        showNotification('Error exporting to Excel', 'error');
        exportBtn.innerHTML = originalText;
        exportBtn.disabled = false;
    }
}

// Export PDF
function exportToPDF() {
    const exportBtn = event.target;
    const originalText = exportBtn.innerHTML;
    exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Exporting...';
    exportBtn.disabled = true;

    // Masquer les boutons d'action temporairement
    const actionButtons = document.querySelectorAll('td:last-child');
    const originalDisplay = [];
    actionButtons.forEach(button => {
        originalDisplay.push(button.style.display);
        button.style.display = 'none';
    });

    html2canvas(document.getElementById('analyticsTable'), {
        scale: 2,
        useCORS: true,
        logging: false
    }).then(canvas => {
        // Restaurer les boutons
        actionButtons.forEach((button, index) => {
            button.style.display = originalDisplay[index];
        });

        const imgData = canvas.toDataURL('image/png');
        const pdf = new jspdf.jsPDF('p', 'mm', 'a4');
        const imgWidth = 190;
        const imgHeight = canvas.height * imgWidth / canvas.width;

        // Titre et en-tête
        pdf.setFontSize(18);
        pdf.setTextColor(40, 40, 40);
        pdf.text('SDG Tracker - Analytics Report', 105, 15, { align: 'center' });
        
        pdf.setFontSize(10);
        pdf.setTextColor(100, 100, 100);
        pdf.text('Generated on: ' + new Date().toLocaleDateString(), 105, 22, { align: 'center' });

        // Statistiques résumées
        pdf.setFontSize(12);
        pdf.setTextColor(60, 60, 60);
        pdf.text('Summary Statistics:', 15, 35);
        
        pdf.setFontSize(10);
        pdf.text(Total Analyses: ${document.querySelector('.col-xl-3:nth-child(1) .h5').textContent}, 20, 45);
        pdf.text(Total CO2 Saved: ${document.querySelector('.col-xl-3:nth-child(2) .h5').textContent}, 20, 52);
        pdf.text(Total Water Saved: ${document.querySelector('.col-xl-3:nth-child(3) .h5').textContent}, 20, 59);
        pdf.text(Total Energy Saved: ${document.querySelector('.col-xl-3:nth-child(4) .h5').textContent}, 20, 66);

        // Tableau
        pdf.addImage(imgData, 'PNG', 10, 80, imgWidth, imgHeight);

        pdf.save(analytics_report_${getFormattedDate()}.pdf);
        showNotification('PDF report downloaded successfully!', 'success');
    }).catch(error => {
        console.error('PDF export error:', error);
        showNotification('Error generating PDF report', 'error');
    }).finally(() => {
        // Restaurer les boutons en cas d'erreur
        actionButtons.forEach((button, index) => {
            button.style.display = originalDisplay[index];
        });
        
        setTimeout(() => {
            exportBtn.innerHTML = originalText;
            exportBtn.disabled = false;
        }, 1000);
    });
}

// === 📈 FONCTIONS UTILITAIRES ===

function getFormattedDate() {
    return new Date().toISOString().split('T')[0];
}

function showNotification(message, type = 'info') {
    // Créer un toast Bootstrap
    const toastHtml = `
        <div class="toast align-items-center text-bg-${type} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = toastContainer.lastElementChild;
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
    
    toastElement.addEventListener('hidden.bs.toast', () => {
        toastElement.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

// === 🔄 MISE À JOUR DES MESSAGES EXISTANTS ===

// Remplacer la gestion des messages existante par celle-ci
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('success');
    
    if (success) {
        let message = '';
        switch(success) {
            case 'added':
                message = 'Analysis added successfully!';
                break;
            case 'updated':
                message = 'Analysis updated successfully!';
                break;
            case 'deleted':
                message = 'Analysis deleted successfully!';
                break;
        }
        
        if (message) {
            showNotification(message, 'success');
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    }
    
    <?php if (!empty($error)): ?>
    showNotification('<?= addslashes($error) ?>', 'error');
    <?php endif; ?>

    // Auto-close modals on success
    if (success) {
        $('#addAnalyticsModal').modal('hide');
        $('#editAnalyticsModal').modal('hide');
        document.getElementById('addAnalyticsForm').reset();
    }

    // Charger les statistiques en temps réel
    loadRealTimeStats();
});

// Fonction pour charger les statistiques en temps réel
function loadRealTimeStats() {
    fetch('../../controller/analysesController.php?action=global_stats')
        .then(response => response.json())
        .then(stats => {
            // Mettre à jour les cartes de statistiques
            updateStatsCards(stats);
        })
        .catch(error => {
            console.error('Error loading stats:', error);
        });
}

function updateStatsCards(stats) {
    // Les cartes sont déjà mises à jour par PHP, mais on peut ajouter des animations
    const cards = document.querySelectorAll('.stats-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease';
        
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 200);
    });
}
</script>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include 'footer.php'; ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top -->
    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

</body>
</html>