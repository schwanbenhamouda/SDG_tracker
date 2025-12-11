<?php
require_once __DIR__ . '/../../controller/integrationController.php';

// Instanciation du controller
$integrationC = new IntegrationC();

// Variables pour les messages
$successMessage = '';
$errorMessage = '';

// Récupérer le terme de recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Gérer les opérations CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // AJOUT d'intégration
    if (isset($_POST['integration_type']) && $_POST['integration_type'] === 'add_integration') {
        $user_id = (int)$_POST['user_id'];
        $api_nom = trim($_POST['api_nom']);
        $type_integration = trim($_POST['type_integration']);
        $date_integration = trim($_POST['date_integration']);
        $status = trim($_POST['status']);
        $description = trim($_POST['description']);
        
        // Vérifier si l'intégration existe déjà
        $allIntegrations = $integrationC->getAllIntegration();
        $integrationExists = false;
        
        foreach ($allIntegrations as $existingIntegration) {
            if (strtolower($existingIntegration->getApiNom()) === strtolower($api_nom) && 
                $existingIntegration->getUserId() === $user_id) {
                $integrationExists = true;
                break;
            }
        }
        
        if ($integrationExists) {
            $errorMessage = 'Integration for this API and user already exists!';
        } else {
            // Create integration object and add it
            $integration = new Integration(0, $user_id, $api_nom, $type_integration, $date_integration, $status, $description);
            
            if ($integrationC->addIntegration($integration)) {
                $successMessage = 'added';
            } else {
                $errorMessage = 'Failed to add integration!';
            }
        }
    }
    
    // MISE À JOUR d'intégration
    if (isset($_POST['integration_type']) && $_POST['integration_type'] === 'update_integration') {
        $id = (int)$_POST['id'];
        $user_id = (int)$_POST['user_id'];
        $api_nom = trim($_POST['api_nom']);
        $type_integration = trim($_POST['type_integration']);
        $date_integration = trim($_POST['date_integration']);
        $status = trim($_POST['status']);
        $description = trim($_POST['description']);
        
        // Vérifier si l'intégration existe déjà (excluant l'actuelle)
        $allIntegrations = $integrationC->getAllIntegration();
        $integrationExists = false;
        
        foreach ($allIntegrations as $existingIntegration) {
            if (strtolower($existingIntegration->getApiNom()) === strtolower($api_nom) && 
                $existingIntegration->getUserId() === $user_id &&
                $existingIntegration->getId() != $id) {
                $integrationExists = true;
                break;
            }
        }
        
        if ($integrationExists) {
            $errorMessage = 'Integration for this API and user already exists!';
        } else {
            // Create integration object and update it
            $integration = new Integration($id, $user_id, $api_nom, $type_integration, $date_integration, $status, $description);
            
            if ($integrationC->updateIntegration($integration)) {
                $successMessage = 'updated';
            } else {
                $errorMessage = 'Failed to update integration!';
            }
        }
    }
    
    // SUPPRESSION d'intégration
    if (isset($_POST['integration_type']) && $_POST['integration_type'] === 'delete_integration') {
        $id = (int)$_POST['id'];
        
        // Get integration details before deletion for the message
        $integration = $integrationC->getIntegrationById($id);
        $integrationName = $integration ? $integration->getApiNom() : 'Unknown Integration';
        
        if ($integrationC->deleteIntegration($id)) {
            $successMessage = 'deleted';
        } else {
            $errorMessage = 'Cannot delete integration "' . $integrationName . '"!';
        }
    }
}

// Récupérer toutes les intégrations
$integrations = $integrationC->getAllIntegration();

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
    header('Location: listintegration.php' . $queryString);
    exit();
}

// ✅ Recherche AJAX (JSON)
if (isset($_GET['action']) && $_GET['action'] === 'search' && isset($_GET['q'])) {
    require_once '../controller/integrationController.php';
    $integrationC = new IntegrationC();
    $results = $integrationC->searchIntegration($_GET['q']);

    header('Content-Type: application/json');
    echo json_encode($results);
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

    <title>SDG Tracker Admin - Integrations</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Dans le <head> de votre listintegration.php -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <style>
        .status-active {
            color: #28a745;
            font-weight: bold;
        }
        .status-inactive {
            color: #dc3545;
            font-weight: bold;
        }
        .status-pending {
            color: #ffc107;
            font-weight: bold;
        }
        .badge-status {
            font-size: 0.8rem;
            padding: 0.3em 0.6em;
        }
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

                    <!-- Add Integration Button -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Integrations</h1>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addIntegrationModal">
                            <i class="fas fa-plus"></i> Add New Integration
                        </button>
                    </div>

                    <!-- Integrations Table -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">All Integrations</h6>
                       <div class="d-flex align-items-center">
                        <!-- Champ de recherche -->
                        <div class="search-box mr-3" style="max-width: 250px;">
                            <input type="text" id="searchIntegration" class="form-control" 
                                placeholder="Search integrations...">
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
                                            <th>API Name</th>
                                            <th>Type</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Description</th>
                                            <th>Actions</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <?php if (empty($integrations)): ?>
                                            <tr>
                                                <td colspan="8" class="text-center py-4">
                                                    <i class="fas fa-inbox fa-2x text-muted mb-2"></i><br>
                                                    No integrations available
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($integrations as $integration): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($integration->getId()); ?></td>
                                                    <td><?= htmlspecialchars($integration->getUserId()); ?></td>
                                                    <td><?= htmlspecialchars($integration->getApiNom()); ?></td>
                                                    <td><?= htmlspecialchars($integration->getTypeIntegration()); ?></td>
                                                    <td><?= htmlspecialchars($integration->getDateIntegration()); ?></td>
                                                    <td>
                                                        <?php
                                                        $status = $integration->getStatus();
                                                        $statusClass = '';
                                                        if ($status === 'active') {
                                                            $statusClass = 'status-active';
                                                            $badgeClass = 'badge-success';
                                                        } elseif ($status === 'inactive') {
                                                            $statusClass = 'status-inactive';
                                                            $badgeClass = 'badge-danger';
                                                        } else {
                                                            $statusClass = 'status-pending';
                                                            $badgeClass = 'badge-warning';
                                                        }
                                                        ?>
                                                        <span class="badge badge-status <?= $badgeClass ?> <?= $statusClass ?>">
                                                            <?= ucfirst(htmlspecialchars($status)); ?>
                                                        </span>
                                                    </td>
                                                    <td><?= htmlspecialchars($integration->getDescription()); ?></td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <!-- Edit Button -->
                                                            <button type="button" class="btn btn-primary btn-sm" 
                                                                    onclick="editIntegration(<?= $integration->getId(); ?>)"
                                                                    title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            
                                                            <!-- Delete Button -->
                                                            <button type="button" class="btn btn-danger btn-sm" 
                                                                    onclick="deleteIntegration(<?= $integration->getId(); ?>, '<?= addslashes($integration->getApiNom()); ?>')"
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

                    <!-- Add Integration Modal -->
                    <div class="modal fade" id="addIntegrationModal" tabindex="-1" role="dialog" aria-labelledby="addIntegrationModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addIntegrationModalLabel">Add New Integration</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addIntegrationForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="integration_type" value="add_integration">
                                        <div class="form-group">
                                            <label for="user_id">User ID</label>
                                            <input type="number" class="form-control" id="user_id" name="user_id" required 
                                                   value="<?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['user_id'])) ? htmlspecialchars($formData['user_id']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="api_nom">API Name</label>
                                            <input type="text" class="form-control" id="api_nom" name="api_nom" required 
                                                   value="<?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['api_nom'])) ? htmlspecialchars($formData['api_nom']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="type_integration">Integration Type</label>
                                            <select class="form-control" id="type_integration" name="type_integration" required>
                                                <option value="">Select Integration Type</option>
                                                <option value="api" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['type_integration']) && $formData['type_integration'] === 'api') ? 'selected' : '' ?>>API</option>
                                                <option value="webhook" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['type_integration']) && $formData['type_integration'] === 'webhook') ? 'selected' : '' ?>>Webhook</option>
                                                <option value="sdk" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['type_integration']) && $formData['type_integration'] === 'sdk') ? 'selected' : '' ?>>SDK</option>
                                                <option value="plugin" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['type_integration']) && $formData['type_integration'] === 'plugin') ? 'selected' : '' ?>>Plugin</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="date_integration">Integration Date</label>
                                            <input type="date" class="form-control" id="date_integration" name="date_integration" required 
                                                   value="<?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['date_integration'])) ? htmlspecialchars($formData['date_integration']) : date('Y-m-d') ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select class="form-control" id="status" name="status" required>
                                                <option value="">Select Status</option>
                                                <option value="active" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['status']) && $formData['status'] === 'active') ? 'selected' : '' ?>>Active</option>
                                                <option value="inactive" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['status']) && $formData['status'] === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                                                <option value="pending" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['status']) && $formData['status'] === 'pending') ? 'selected' : '' ?>>Pending</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea class="form-control" id="description" name="description" rows="3" required><?= (isset($formData['integration_type']) && $formData['integration_type'] === 'add_integration' && isset($formData['description'])) ? htmlspecialchars($formData['description']) : '' ?></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Add Integration</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Integration Modal -->
                    <div class="modal fade" id="editIntegrationModal" tabindex="-1" role="dialog" aria-labelledby="editIntegrationModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editIntegrationModalLabel">Edit Integration</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="editIntegrationForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="integration_type" value="update_integration">
                                        <input type="hidden" id="edit_id" name="id" value="<?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['id'])) ? htmlspecialchars($formData['id']) : '' ?>">
                                        <div class="form-group">
                                            <label for="edit_user_id">User ID</label>
                                            <input type="number" class="form-control" id="edit_user_id" name="user_id" required 
                                                   value="<?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['user_id'])) ? htmlspecialchars($formData['user_id']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_api_nom">API Name</label>
                                            <input type="text" class="form-control" id="edit_api_nom" name="api_nom" required 
                                                   value="<?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['api_nom'])) ? htmlspecialchars($formData['api_nom']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_type_integration">Integration Type</label>
                                            <select class="form-control" id="edit_type_integration" name="type_integration" required>
                                                <option value="">Select Integration Type</option>
                                                <option value="api" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['type_integration']) && $formData['type_integration'] === 'api') ? 'selected' : '' ?>>API</option>
                                                <option value="webhook" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['type_integration']) && $formData['type_integration'] === 'webhook') ? 'selected' : '' ?>>Webhook</option>
                                                <option value="sdk" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['type_integration']) && $formData['type_integration'] === 'sdk') ? 'selected' : '' ?>>SDK</option>
                                                <option value="plugin" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['type_integration']) && $formData['type_integration'] === 'plugin') ? 'selected' : '' ?>>Plugin</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_date_integration">Integration Date</label>
                                            <input type="date" class="form-control" id="edit_date_integration" name="date_integration" required 
                                                   value="<?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['date_integration'])) ? htmlspecialchars($formData['date_integration']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_status">Status</label>
                                            <select class="form-control" id="edit_status" name="status" required>
                                                <option value="">Select Status</option>
                                                <option value="active" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['status']) && $formData['status'] === 'active') ? 'selected' : '' ?>>Active</option>
                                                <option value="inactive" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['status']) && $formData['status'] === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                                                <option value="pending" <?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['status']) && $formData['status'] === 'pending') ? 'selected' : '' ?>>Pending</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_description">Description</label>
                                            <textarea class="form-control" id="edit_description" name="description" rows="3" required><?= (isset($formData['integration_type']) && $formData['integration_type'] === 'update_integration' && isset($formData['description'])) ? htmlspecialchars($formData['description']) : '' ?></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update Integration</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

<script>
// Function to handle edit integration
function editIntegration(id) {
    // Fetch integration data via AJAX
    fetch('../../controller/integrationController.php?action=get&id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error: ' + data.error);
                return;
            }
            
            // Populate the edit form
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_user_id').value = data.user_id;
            document.getElementById('edit_api_nom').value = data.api_nom;
            document.getElementById('edit_type_integration').value = data.type_integration;
            document.getElementById('edit_date_integration').value = data.date_integration;
            document.getElementById('edit_status').value = data.status;
            document.getElementById('edit_description').value = data.description;
            
            // Show the edit modal
            $('#editIntegrationModal').modal('show');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while fetching integration data');
        });
}
// Function to handle delete integration
function deleteIntegration(id, apiName) {
    if (confirm('Are you sure you want to delete integration: "' + apiName + '"?')) {
        // Create and submit delete form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'listintegration.php';                   
        const integrationInput = document.createElement('input');
        integrationInput.type = 'hidden';
        integrationInput.name = 'integration_type';
        integrationInput.value = 'delete_integration';
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = id;
        form.appendChild(integrationInput);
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
            alert('Integration added successfully!');
            break;
            case 'updated':
            alert('Integration updated successfully!');
            break;
            case 'deleted':
            alert('Integration deleted successfully!');
            break;
        }
        // Remove parameters from URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }                        
    // Error message is handled by PHP and passed directly to JavaScript
    <?php if (!empty($error)): ?>
    alert('<?= addslashes($error) ?>');                           
    // Auto-show the appropriate modal when there's an error
    <?php if (isset($formData['integration_type'])): ?>
    <?php if ($formData['integration_type'] === 'add_integration'): ?>
    $('#addIntegrationModal').modal('show');
    <?php elseif ($formData['integration_type'] === 'update_integration'): ?>
    $('#editIntegrationModal').modal('show');
    <?php endif; ?>
    <?php endif; ?>
    <?php endif; ?>

    // Auto-close modals if there were success messages
    if (success) {
        $('#addIntegrationModal').modal('hide');
        $('#editIntegrationModal').modal('hide');
        document.getElementById('addIntegrationForm').reset();
    }
});
//fonction to handle le recherche
document.getElementById('searchIntegration').addEventListener('input', function() {
    const q = this.value.trim();

    fetch(../controller/integrationController.php?action=search&q=${encodeURIComponent(q)})
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector('#integrationTable tbody');
            tbody.innerHTML = '';

            data.forEach(row => {
                tbody.innerHTML += `
                    <tr>
                        <td>${row.id}</td>
                        <td>${row.user_id}</td>
                        <td>${row.api_nom}</td>
                        <td>${row.type_integration}</td>
                        <td>${row.date_integration}</td>
                        <td>${row.statut}</td>
                        <td>${row.description}</td>
                    </tr>
                `;
            });
        })
        .catch(err => console.error(err));
});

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

<!-- pour rendre la partie recherche fonctionnelle -->
<script>
// ===🔍 Recherche dynamique des intégrations ===
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchIntegration');
    const tableBody = document.querySelector('table tbody');

    if (!searchInput || !tableBody) {
        console.error('Search elements not found');
        return;
    }

    let searchTimeout;
    
    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.trim();
        clearTimeout(searchTimeout);
        
        searchTimeout = setTimeout(() => {
            if (query.length === 0) {
                // Si la recherche est vide, recharger la page pour voir toutes les intégrations
                window.location.href = 'listintegration.php';
                return;
            }
            
            performSearch(query);
        }, 500); // Délai de 500ms pour éviter trop de requêtes
    });

    function performSearch(query) {
        // Afficher un indicateur de chargement
        tableBody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Searching...</p>
                </td>
            </tr>`;

        // Faire la requête AJAX
        fetch(../../controller/integrationController.php?action=search&q=${encodeURIComponent(query)})
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                renderResults(data);
            })
            .catch(error => {
                console.error('Search error:', error);
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center py-4 text-danger">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                            Error performing search. Please try again.
                        </td>
                    </tr>`;
            });
    }

    function renderResults(data) {
        if (data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="fas fa-search fa-2x text-muted mb-2"></i><br>
                        No integrations found matching your search criteria
                    </td>
                </tr>`;
            return;
        }

        let html = '';
        data.forEach(integration => {
            const statusBadge = getStatusBadge(integration.status);
            const statusText = integration.status.charAt(0).toUpperCase() + integration.status.slice(1);
            
            html += `
                <tr>
                    <td>${integration.id}</td>
                    <td>${integration.user_id}</td>
                    <td>${escapeHtml(integration.api_nom)}</td>
                    <td>${escapeHtml(integration.type_integration)}</td>
                    <td>${integration.date_integration}</td>
                    <td>
                        <span class="badge badge-status ${statusBadge}">
                            ${statusText}
                        </span>
                    </td>
                    <td>${escapeHtml(integration.description)}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-primary" 
                                onclick="editIntegration(${integration.id})"
                                title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-danger" 
                                onclick="deleteIntegration(${integration.id}, '${escapeHtml(integration.api_nom)}')"
                                title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>`;
        });
        
        tableBody.innerHTML = html;
    }

    function getStatusBadge(status) {
        switch (status) {
            case 'active': return 'badge-success';
            case 'inactive': return 'badge-danger';
            case 'pending': return 'badge-warning';
            default: return 'badge-secondary';
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});

// Fonctions globales pour l'édition et suppression
function editIntegration(id) {
    fetch(../../controller/integrationController.php?action=get&id=${id})
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error: ' + data.error);
                return;
            }
            
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_user_id').value = data.user_id;
            document.getElementById('edit_api_nom').value = data.api_nom;
            document.getElementById('edit_type_integration').value = data.type_integration;
            document.getElementById('edit_date_integration').value = data.date_integration;
            document.getElementById('edit_status').value = data.status;
            document.getElementById('edit_description').value = data.description;
            
            $('#editIntegrationModal').modal('show');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while fetching integration data');
        });
}

function deleteIntegration(id, apiName) {
    if (confirm('Are you sure you want to delete integration: "' + apiName + '"?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'listintegration.php';
        
        const integrationInput = document.createElement('input');
        integrationInput.type = 'hidden';
        integrationInput.name = 'integration_type';
        integrationInput.value = 'delete_integration';
        
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = id;
        
        form.appendChild(integrationInput);
        form.appendChild(idInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Gestion des messages de succès/erreur
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('success');
    
    if (success) {
        let message = '';
        switch(success) {
            case 'added':
                message = 'Integration added successfully!';
                break;
            case 'updated':
                message = 'Integration updated successfully!';
                break;
            case 'deleted':
                message = 'Integration deleted successfully!';
                break;
        }
        
        if (message) {
            alert(message);
            // Nettoyer l'URL
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    }
    
    // Gestion des erreurs depuis la session PHP
    <?php if (!empty($error)): ?>
    alert('<?= addslashes($error) ?>');
    <?php endif; ?>
});
// Fonction pour exporter en Excel
function exportToExcel() {
    // Afficher un indicateur de chargement
    const exportBtn = event.target;
    const originalText = exportBtn.innerHTML;
    exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Exporting...';
    exportBtn.disabled = true;

    // Récupérer les données du tableau
    const table = document.querySelector('.table');
    const rows = table.querySelectorAll('tbody tr');
    
    let csvContent = "data:text/csv;charset=utf-8,";
    
    // En-têtes
    const headers = [];
    table.querySelectorAll('thead th').forEach(header => {
        // Exclure la colonne Actions
        if (!header.textContent.includes('Actions')) {
            headers.push(header.textContent.trim());
        }
    });
    csvContent += headers.join(',') + '\r\n';
    
    // Données
    rows.forEach(row => {
        const rowData = [];
        const cells = row.querySelectorAll('td');
        
        cells.forEach((cell, index) => {
            // Exclure la dernière colonne (Actions)
            if (index < cells.length - 1) {
                let cellText = cell.textContent.trim();
                
                // Nettoyer le texte (supprimer les badges, etc.)
                if (cell.querySelector('.badge')) {
                    cellText = cell.querySelector('.badge').textContent.trim();
                }
                
                // Échapper les virgules et guillemets
                cellText = cellText.replace(/"/g, '""');
                if (cellText.includes(',') || cellText.includes('"') || cellText.includes('\n')) {
                    cellText = '"' + cellText + '"';
                }
                
                rowData.push(cellText);
            }
        });
        
        csvContent += rowData.join(',') + '\r\n';
    });
    
    // Créer et télécharger le fichier
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', 'integrations_' + new Date().toISOString().split('T')[0] + '.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Restaurer le bouton
    setTimeout(() => {
        exportBtn.innerHTML = originalText;
        exportBtn.disabled = false;
    }, 1000);
}
// Fonction pour exporter en PDF
function exportToPDF() {
    const exportBtn = event.target;
    const originalText = exportBtn.innerHTML;
    exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Exporting...';
    exportBtn.disabled = true;

    // Utiliser html2canvas pour capturer le tableau
    const tableElement = document.querySelector('.table');
    
    html2canvas(tableElement, {
        scale: 2, // Meilleure qualité
        useCORS: true,
        logging: false
    }).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jspdf.jsPDF('p', 'mm', 'a4');
        const imgWidth = 210; // A4 width in mm
        const pageHeight = 295; // A4 height in mm
        const imgHeight = canvas.height * imgWidth / canvas.width;
        let heightLeft = imgHeight;
        let position = 10;

        // Titre
        pdf.setFontSize(16);
        pdf.text('Integrations Report', 105, 15, { align: 'center' });
        pdf.setFontSize(10);
        pdf.text('Generated on: ' + new Date().toLocaleDateString(), 105, 22, { align: 'center' });

        // Image du tableau
        pdf.addImage(imgData, 'PNG', 0, 30, imgWidth, imgHeight);
        
        heightLeft -= pageHeight;

        // Pages supplémentaires si nécessaire
        while (heightLeft >= 0) {
            position = heightLeft - imgHeight + 30;
            pdf.addPage();
            pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
        }

        // Télécharger le PDF
        pdf.save('integrations_' + new Date().toISOString().split('T')[0] + '.pdf');
        
        // Restaurer le bouton
        exportBtn.innerHTML = originalText;
        exportBtn.disabled = false;
    }).catch(error => {
        console.error('PDF export error:', error);
        alert('Error generating PDF. Please try again.');
        exportBtn.innerHTML = originalText;
        exportBtn.disabled = false;
    });
}
</script>

</body>
</html>