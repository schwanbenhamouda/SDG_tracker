<?php
require_once '../../Controller/ActionController.php';
require_once '../../Controller/ActionCategoryController.php';

$controller = new ActionController();
$categoryController = new ActionCategoryController();

// Variables pour les messages
$successMessage = '';
$errorMessage = '';

// Récupérer le terme de recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Gérer les opérations CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // AJOUT d'action
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'add_action') {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $category_id = (int)$_POST['category_id'];
        $points_value = (int)$_POST['points_value'];
        $co2_saved_kg = (float)$_POST['co2_saved_kg'];
        $water_saved_liters = (float)$_POST['water_saved_liters'];
        $energy_saved_kwh = (float)$_POST['energy_saved_kwh'];
        
        // Check if action name already exists by getting all actions and checking names
        $allActions = $controller->getAllActions();
        $nameExists = false;
        
        foreach ($allActions as $existingAction) {
            if (strtolower($existingAction->getName()) === strtolower($name)) {
                $nameExists = true;
                break;
            }
        }
        
        if ($nameExists) {
            $errorMessage = 'Action "' . $name . '" already exists!';
        } else {
            // Create action object and add it
            $action = new Action(0, $name, $description, $category_id, $points_value, $co2_saved_kg, $water_saved_liters, $energy_saved_kwh);
            
            if ($controller->addAction($action)) {
                $successMessage = 'added';
            } else {
                $errorMessage = 'Failed to add action!';
            }
        }
    }
    
    // MISE À JOUR d'action
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'update_action') {
        $id = (int)$_POST['id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $category_id = (int)$_POST['category_id'];
        $points_value = (int)$_POST['points_value'];
        $co2_saved_kg = (float)$_POST['co2_saved_kg'];
        $water_saved_liters = (float)$_POST['water_saved_liters'];
        $energy_saved_kwh = (float)$_POST['energy_saved_kwh'];
        
        // Check if action name already exists (excluding current action)
        $allActions = $controller->getAllActions();
        $nameExists = false;
        
        foreach ($allActions as $existingAction) {
            if (strtolower($existingAction->getName()) === strtolower($name) && $existingAction->getId() != $id) {
                $nameExists = true;
                break;
            }
        }
        
        if ($nameExists) {
            $errorMessage = 'Action "' . $name . '" already exists!';
        } else {
            // Create action object and update it
            $action = new Action($id, $name, $description, $category_id, $points_value, $co2_saved_kg, $water_saved_liters, $energy_saved_kwh);
            
            if ($controller->updateAction($action)) {
                $successMessage = 'updated';
            } else {
                $errorMessage = 'Failed to update action!';
            }
        }
    }
    
    // SUPPRESSION d'action
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'delete_action') {
        $id = (int)$_POST['id'];
        
        // Get action name before deletion for the message
        $action = $controller->getActionById($id);
        $actionName = $action ? $action->getName() : 'Unknown Action';
        
        if ($controller->deleteAction($id)) {
            $successMessage = 'deleted';
        } else {
            $errorMessage = 'Cannot delete action "' . $actionName . '"!';
        }
    }
}

// Récupérer les actions avec recherche si applicable
if (!empty($search)) {
    $actions = $controller->searchActions($search);
} else {
    $actions = $controller->getAllActions();
}

// Récupérer toutes les catégories pour les dropdowns
$allCategories = $categoryController->getAllCategories();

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
    header('Location: list_actions.php' . $queryString);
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

    <title>SDG Tracker Admin - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .category-warning {
            color: #dc3545;
            font-style: italic;
        }
        .category-badge {
            font-size: 0.8rem;
            padding: 0.3em 0.6em;
        }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-globe-americas"></i>
                </div>
                <div class="sidebar-brand-text mx-2">SDG Tracker</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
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
        
                        <!-- Nav Item - Actions Collapse Menu -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
        aria-expanded="true" aria-controls="collapsePages">
        <i class="fas fa-fw fa-tasks"></i>
        <span>Actions</span>
    </a>
    <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="list_categories.php">
                <i class="fas fa-fw fa-tags mr-2"></i>Categories
            </a>
            <a class="collapse-item" href="list_actions.php">
                <i class="fas fa-fw fa-tasks mr-2"></i>Actions
            </a>
            <a class="collapse-item" href="list_sdgs.php">
                <i class="fas fa-fw fa-globe mr-2"></i>SDGs
            </a>
            <a class="collapse-item" href="list_action_sdg_mappings.php">
                <i class="fas fa-fw fa-link mr-2"></i>Mappings
            </a>
        </div>
    </div>
</li>

            <!-- Nav Item - Charts -->
            <li class="nav-item">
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

            <!-- Sidebar Message -->
            <div class="sidebar-card d-none d-lg-flex">
                <img class="sidebar-card-illustration mb-2" src="img/undraw_rocket.svg" alt="...">
                <p class="text-center mb-2"><strong>SB Admin Pro</strong> is packed with premium features, components, and more!</p>
                <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">Upgrade to Pro!</a>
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
                    <form method="GET" action="" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Search by action ID or name..."
                                aria-label="Search" aria-describedby="basic-addon2" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Alerts Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div>
                                        <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 7, 2019</div>
                                        $290.29 has been deposited into your account!
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 2, 2019</div>
                                        Spending Alert: We've noticed unusually high spending for your account.
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                            </div>
                        </li>

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter">7</span>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    Message Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_1.svg"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">Hi there! I am wondering if you can help me with a
                                            problem I've been having.</div>
                                        <div class="small text-gray-500">Emily Fowler · 58m</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_2.svg"
                                            alt="...">
                                        <div class="status-indicator"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">I have the photos that you ordered last month, how
                                            would you like them sent to you?</div>
                                        <div class="small text-gray-500">Jae Chun · 1d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_3.svg"
                                            alt="...">
                                        <div class="status-indicator bg-warning"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Last month's report looks great, I am very happy with
                                            the progress so far, keep up the good work!</div>
                                        <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Am I a good boy? The reason I ask is because someone
                                            told me that people say this to all dogs, even if they aren't good...</div>
                                        <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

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

                    <!-- Add Action Button -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Actions</h1>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addActionModal">
                            <i class="fas fa-plus"></i> Add New Action
                        </button>
                    </div>

                    <!-- Actions Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">All Actions</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Category</th>
                                            <th>Points Value</th>
                                            <th>CO2 Saved (kg)</th>
                                            <th>Water Saved (L)</th>
                                            <th>Energy Saved (kWh)</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($actions)): ?>
                                            <tr>
                                                <td colspan="9" class="text-center py-4">
                                                    <?php if (!empty($search)): ?>
                                                        <i class="fas fa-search fa-2x text-muted mb-2"></i><br>
                                                        No actions found for "<?= htmlspecialchars($search) ?>"
                                                    <?php else: ?>
                                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i><br>
                                                        No actions available
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($actions as $action) : ?>
                                                <?php 
                                                // Vérifier si la catégorie existe toujours
                                                $category = $categoryController->getCategoryById($action->getCategoryId());
                                                ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($action->getId()); ?></td>
                                                    <td><?= htmlspecialchars($action->getName()); ?></td>
                                                    <td><?= htmlspecialchars($action->getDescription()); ?></td>
                                                    <td>
                                                        <?php if ($category): ?>
                                                            <span class="badge category-badge badge-primary">
                                                                <?= htmlspecialchars($category->getName()); ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="category-warning">
                                                                <i class="fas fa-exclamation-triangle"></i>
                                                                Category #<?= htmlspecialchars($action->getCategoryId()); ?> not found
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($action->getPointsValue()); ?></td>
                                                    <td><?= htmlspecialchars($action->getCo2SavedKg()); ?></td>
                                                    <td><?= htmlspecialchars($action->getWaterSavedLiters()); ?></td>
                                                    <td><?= htmlspecialchars($action->getEnergySavedKwh()); ?></td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <!-- Edit Button -->
                                                            <button type="button" class="btn btn-primary btn-sm" 
                                                                    onclick="editAction(<?= $action->getId(); ?>)"
                                                                    title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            
                                                            <!-- Delete Button -->
                                                            <button type="button" class="btn btn-danger btn-sm" 
                                                                    onclick="deleteAction(<?= $action->getId(); ?>, '<?= addslashes($action->getName()); ?>')"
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

                    <!-- Add Action Modal -->
                    <div class="modal fade" id="addActionModal" tabindex="-1" role="dialog" aria-labelledby="addActionModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addActionModalLabel">Add New Action</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addActionForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="action_type" value="add_action">
                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <input type="text" class="form-control" id="name" name="name" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'add_action' && isset($formData['name'])) ? htmlspecialchars($formData['name']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea class="form-control" id="description" name="description" rows="3" required><?= (isset($formData['action_type']) && $formData['action_type'] === 'add_action' && isset($formData['description'])) ? htmlspecialchars($formData['description']) : '' ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="category_id">Category</label>
                                            <select class="form-control" id="category_id" name="category_id" required>
                                                <option value="">Select a Category</option>
                                                <?php foreach ($allCategories as $category): ?>
                                                    <option value="<?= $category->getId(); ?>" 
                                                        <?= (isset($formData['action_type']) && $formData['action_type'] === 'add_action' && isset($formData['category_id']) && $formData['category_id'] == $category->getId()) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($category->getName()); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="points_value">Points Value</label>
                                            <input type="number" class="form-control" id="points_value" name="points_value" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'add_action' && isset($formData['points_value'])) ? htmlspecialchars($formData['points_value']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="co2_saved_kg">CO2 Saved (kg)</label>
                                            <input type="number" step="0.01" class="form-control" id="co2_saved_kg" name="co2_saved_kg" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'add_action' && isset($formData['co2_saved_kg'])) ? htmlspecialchars($formData['co2_saved_kg']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="water_saved_liters">Water Saved (L)</label>
                                            <input type="number" step="0.01" class="form-control" id="water_saved_liters" name="water_saved_liters" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'add_action' && isset($formData['water_saved_liters'])) ? htmlspecialchars($formData['water_saved_liters']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="energy_saved_kwh">Energy Saved (kWh)</label>
                                            <input type="number" step="0.01" class="form-control" id="energy_saved_kwh" name="energy_saved_kwh" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'add_action' && isset($formData['energy_saved_kwh'])) ? htmlspecialchars($formData['energy_saved_kwh']) : '' ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Add Action</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Action Modal -->
                    <div class="modal fade" id="editActionModal" tabindex="-1" role="dialog" aria-labelledby="editActionModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editActionModalLabel">Edit Action</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="editActionForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="action_type" value="update_action">
                                        <input type="hidden" id="edit_id" name="id" value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'update_action' && isset($formData['id'])) ? htmlspecialchars($formData['id']) : '' ?>">
                                        <div class="form-group">
                                            <label for="edit_name">Name</label>
                                            <input type="text" class="form-control" id="edit_name" name="name" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'update_action' && isset($formData['name'])) ? htmlspecialchars($formData['name']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_description">Description</label>
                                            <textarea class="form-control" id="edit_description" name="description" rows="3" required><?= (isset($formData['action_type']) && $formData['action_type'] === 'update_action' && isset($formData['description'])) ? htmlspecialchars($formData['description']) : '' ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_category_id">Category</label>
                                            <select class="form-control" id="edit_category_id" name="category_id" required>
                                                <option value="">Select a Category</option>
                                                <?php foreach ($allCategories as $category): ?>
                                                    <option value="<?= $category->getId(); ?>" 
                                                        <?= (isset($formData['action_type']) && $formData['action_type'] === 'update_action' && isset($formData['category_id']) && $formData['category_id'] == $category->getId()) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($category->getName()); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_points_value">Points Value</label>
                                            <input type="number" class="form-control" id="edit_points_value" name="points_value" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'update_action' && isset($formData['points_value'])) ? htmlspecialchars($formData['points_value']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_co2_saved_kg">CO2 Saved (kg)</label>
                                            <input type="number" step="0.01" class="form-control" id="edit_co2_saved_kg" name="co2_saved_kg" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'update_action' && isset($formData['co2_saved_kg'])) ? htmlspecialchars($formData['co2_saved_kg']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_water_saved_liters">Water Saved (L)</label>
                                            <input type="number" step="0.01" class="form-control" id="edit_water_saved_liters" name="water_saved_liters" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'update_action' && isset($formData['water_saved_liters'])) ? htmlspecialchars($formData['water_saved_liters']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_energy_saved_kwh">Energy Saved (kWh)</label>
                                            <input type="number" step="0.01" class="form-control" id="edit_energy_saved_kwh" name="energy_saved_kwh" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'update_action' && isset($formData['energy_saved_kwh'])) ? htmlspecialchars($formData['energy_saved_kwh']) : '' ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update Action</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                    // Function to handle edit action
                    function editAction(id) {
                        fetch(`../../Controller/ActionController.php?action=get&id=${id}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    const action = data.data;
                                    document.getElementById('edit_id').value = action.id;
                                    document.getElementById('edit_name').value = action.name;
                                    document.getElementById('edit_description').value = action.description;
                                    document.getElementById('edit_category_id').value = action.category_id;
                                    document.getElementById('edit_points_value').value = action.points_value;
                                    document.getElementById('edit_co2_saved_kg').value = action.co2_saved_kg;
                                    document.getElementById('edit_water_saved_liters').value = action.water_saved_liters;
                                    document.getElementById('edit_energy_saved_kwh').value = action.energy_saved_kwh;
                                    
                                    $('#editActionModal').modal('show');
                                } else {
                                    alert('Failed to fetch action data: ' + data.message);
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('An error occurred while fetching action data');
                            });
                    }

                    // Function to handle delete action
                    function deleteAction(id, name) {
                        if (confirm(`Are you sure you want to delete action: "${name}"?`)) {
                            // Create and submit delete form
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = 'list_actions.php';
                            
                            const actionInput = document.createElement('input');
                            actionInput.type = 'hidden';
                            actionInput.name = 'action_type';
                            actionInput.value = 'delete_action';
                            
                            const idInput = document.createElement('input');
                            idInput.type = 'hidden';
                            idInput.name = 'id';
                            idInput.value = id;
                            
                            form.appendChild(actionInput);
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
                                    alert('Action added successfully!');
                                    break;
                                case 'updated':
                                    alert('Action updated successfully!');
                                    break;
                                case 'deleted':
                                    alert('Action deleted successfully!');
                                    break;
                            }
                            // Remove parameters from URL
                            window.history.replaceState({}, document.title, window.location.pathname + (urlParams.get('search') ? '?search=' + urlParams.get('search') : ''));
                        }
                        
                        // Error message is handled by PHP and passed directly to JavaScript
                        <?php if (!empty($error)): ?>
                            alert('<?= addslashes($error) ?>');
                            
                            // Auto-show the appropriate modal when there's an error
                            <?php if (isset($formData['action_type'])): ?>
                                <?php if ($formData['action_type'] === 'add_action'): ?>
                                    $('#addActionModal').modal('show');
                                <?php elseif ($formData['action_type'] === 'update_action'): ?>
                                    $('#editActionModal').modal('show');
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        // Auto-close modals if there were success messages
                        if (success) {
                            $('#addActionModal').modal('hide');
                            $('#editActionModal').modal('hide');
                            document.getElementById('addActionForm').reset();
                        }
                    });
                    </script>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; SDG Tracker <?= date('Y') ?></span>
                    </div>
                </div>
            </footer>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top -->
    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ready to Logout?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

</body>
</html>