<?php
require_once '../../Controller/ActionController.php';
require_once '../../Controller/SdgsController.php';

// Initialiser les contrôleurs
$actionController = new ActionController();
$sdgsController = new SdgsController();

// Connexion à la base de données
require_once '../../bd.php';
$db = bd::getConnection();

// Variables pour les messages JavaScript
$jsSuccessMessage = '';
$jsErrorMessage = '';

// Récupérer le terme de recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Gérer les opérations CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // AJOUT de mapping
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'add_mapping') {
        $actionId = (int)$_POST['action_id'];
        $sdgId = (int)$_POST['sdg_id'];
        $impactWeight = (float)$_POST['impact_weight'];
        
        // Vérifier si le mapping existe déjà
        $checkStmt = $db->prepare("SELECT COUNT(*) FROM action_sdg_mapping WHERE action_id = ? AND sdg_id = ?");
        $checkStmt->execute([$actionId, $sdgId]);
        
        if ($checkStmt->fetchColumn() == 0) {
            // Ajouter le mapping
            $insertStmt = $db->prepare("INSERT INTO action_sdg_mapping (action_id, sdg_id, impact_weight) VALUES (?, ?, ?)");
            if ($insertStmt->execute([$actionId, $sdgId, $impactWeight])) {
                $jsSuccessMessage = 'Mapping added successfully!';
            } else {
                $jsErrorMessage = 'Failed to add mapping. Please try again.';
            }
        } else {
            $jsErrorMessage = 'This action-SDG mapping already exists!';
        }
    }
    
    // MISE À JOUR de mapping
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'update_mapping') {
        $mappingId = (int)$_POST['mapping_id'];
        $actionId = (int)$_POST['action_id'];
        $sdgId = (int)$_POST['sdg_id'];
        $impactWeight = (float)$_POST['impact_weight'];
        
        // Vérifier si un autre mapping existe déjà (pour éviter les doublons)
        $checkStmt = $db->prepare("SELECT COUNT(*) FROM action_sdg_mapping WHERE action_id = ? AND sdg_id = ? AND id != ?");
        $checkStmt->execute([$actionId, $sdgId, $mappingId]);
        
        if ($checkStmt->fetchColumn() == 0) {
            // Mettre à jour le mapping
            $updateStmt = $db->prepare("UPDATE action_sdg_mapping SET action_id = ?, sdg_id = ?, impact_weight = ? WHERE id = ?");
            if ($updateStmt->execute([$actionId, $sdgId, $impactWeight, $mappingId])) {
                $jsSuccessMessage = 'Mapping updated successfully!';
            } else {
                $jsErrorMessage = 'Failed to update mapping. Please try again.';
            }
        } else {
            $jsErrorMessage = 'This action-SDG mapping already exists!';
        }
    }
    
    // SUPPRESSION de mapping
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'delete_mapping') {
        $mappingId = (int)$_POST['mapping_id'];
        $deleteStmt = $db->prepare("DELETE FROM action_sdg_mapping WHERE id = ?");
        if ($deleteStmt->execute([$mappingId])) {
            $jsSuccessMessage = 'Mapping deleted successfully!';
        } else {
            $jsErrorMessage = 'Failed to delete mapping. Please try again.';
        }
    }
}

// Récupérer les mappings avec recherche si applicable
if (!empty($search)) {
    // Recherche dans les mappings par nom d'action ou SDG
    $sql = "SELECT m.*, a.name as action_name, s.sdg_number, s.title as sdg_title, s.color_hex as sdg_color
            FROM action_sdg_mapping m
            JOIN eco_actions a ON m.action_id = a.id
            JOIN sdgs s ON m.sdg_id = s.id
            WHERE a.name LIKE ? OR s.title LIKE ? OR s.sdg_number LIKE ?
            ORDER BY m.action_id, m.sdg_id";
    
    $searchTerm = "%$search%";
    $stmt = $db->prepare($sql);
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    $mappingsData = $stmt->fetchAll();
} else {
    // Récupérer tous les mappings avec les noms d'actions et SDGs
    $sql = "SELECT m.*, a.name as action_name, s.sdg_number, s.title as sdg_title, s.color_hex as sdg_color
            FROM action_sdg_mapping m
            JOIN eco_actions a ON m.action_id = a.id
            JOIN sdgs s ON m.sdg_id = s.id
            ORDER BY m.action_id, m.sdg_id";

    $stmt = $db->query($sql);
    $mappingsData = $stmt->fetchAll();
}

// Récupérer les actions et SDGs pour les dropdowns
$actions = $actionController->getAllActions();
$sdgs = $sdgsController->getAllSdgs();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SDG Tracker Admin - Action-SDG Mappings</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .color-badge {
            display: inline-block;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 8px;
            vertical-align: middle;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .impact-weight {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: normal;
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
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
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
                    <span>Analytics</span>
                </a>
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
                            <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Search by action name, SDG name or number..."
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
                                <form method="GET" action="" class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" name="search" class="form-control bg-light border-0 small"
                                            placeholder="Search by action name, SDG name or number..." aria-label="Search"
                                            aria-describedby="basic-addon2" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit">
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

                    <!-- Add Mapping Button -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Action SDG Mappings</h1>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addMappingModal">
                            <i class="fas fa-plus"></i> Add New Mapping
                        </button>
                    </div>

                    <!-- Mappings Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <?php if (!empty($search)): ?>
                                    Search Results for "<?= htmlspecialchars($search) ?>"
                                <?php else: ?>
                                    All Action SDG Mappings
                                <?php endif; ?>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Action</th>
                                            <th>SDG</th>
                                            <th>Impact Weight</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($mappingsData)): ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-4">
                                                    <?php if (!empty($search)): ?>
                                                        <i class="fas fa-search fa-2x text-muted mb-2"></i><br>
                                                        No mappings found for "<?= htmlspecialchars($search) ?>"
                                                    <?php else: ?>
                                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i><br>
                                                        No mappings available. Click "Add New Mapping" to create one.
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($mappingsData as $data): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($data['id']); ?></td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($data['action_name']); ?></strong>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="color-badge" style="background-color: <?= htmlspecialchars($data['sdg_color']); ?>"></div>
                                                            <div>
                                                                <strong>SDG <?= htmlspecialchars($data['sdg_number']); ?>:</strong><br>
                                                                <?= htmlspecialchars($data['sdg_title']); ?>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="impact-weight">
                                                            <?= htmlspecialchars($data['impact_weight']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <!-- Edit Button -->
                                                            <button type="button" class="btn btn-primary btn-sm" 
                                                                    onclick="editMapping(
                                                                        <?= $data['id']; ?>,
                                                                        <?= $data['action_id']; ?>,
                                                                        <?= $data['sdg_id']; ?>,
                                                                        <?= $data['impact_weight']; ?>,
                                                                        '<?= addslashes($data['action_name']); ?>',
                                                                        '<?= addslashes($data['sdg_title']); ?>'
                                                                    )"
                                                                    title="Edit">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </button>
                                                            
                                                            <!-- Delete Button -->
                                                            <button type="button" class="btn btn-danger btn-sm" 
                                                                    onclick="deleteMapping(<?= $data['id']; ?>, '<?= addslashes($data['action_name']); ?> - SDG <?= addslashes($data['sdg_number']); ?>')"
                                                                    title="Delete">
                                                                <i class="fas fa-trash"></i> Delete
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

                    <!-- Add Mapping Modal -->
                    <div class="modal fade" id="addMappingModal" tabindex="-1" role="dialog" aria-labelledby="addMappingModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addMappingModalLabel">Add New Action-SDG Mapping</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addMappingForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="action_type" value="add_mapping">
                                        <div class="form-group">
                                            <label for="action_id">Action</label>
                                            <select class="form-control" id="action_id" name="action_id" required>
                                                <option value="">Select an Action</option>
                                                <?php foreach ($actions as $action): ?>
                                                    <option value="<?= $action->getId(); ?>">
                                                        <?= htmlspecialchars($action->getName()); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="sdg_id">SDG</label>
                                            <select class="form-control" id="sdg_id" name="sdg_id" required>
                                                <option value="">Select an SDG</option>
                                                <?php foreach ($sdgs as $sdg): ?>
                                                    <option value="<?= $sdg->getId(); ?>" data-color="<?= $sdg->getColorHex(); ?>">
                                                        SDG <?= $sdg->getSdgNumber(); ?>: <?= htmlspecialchars($sdg->getTitle()); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="impact_weight">Impact Weight</label>
                                            <input type="number" step="0.01" min="0.1" max="2.0" class="form-control" 
                                                   id="impact_weight" name="impact_weight" value="1.0" required>
                                            <small class="form-text text-muted">
                                                Weight between 0.1 and 2.0 (default: 1.0). 
                                                Higher weight means greater impact on this SDG.
                                            </small>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Add Mapping</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Mapping Modal -->
                    <div class="modal fade" id="editMappingModal" tabindex="-1" role="dialog" aria-labelledby="editMappingModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editMappingModalLabel">Edit Action-SDG Mapping</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="editMappingForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="action_type" value="update_mapping">
                                        <input type="hidden" id="edit_mapping_id" name="mapping_id">
                                        <div class="form-group">
                                            <label for="edit_action_id">Action</label>
                                            <select class="form-control" id="edit_action_id" name="action_id" required>
                                                <option value="">Select an Action</option>
                                                <?php foreach ($actions as $action): ?>
                                                    <option value="<?= $action->getId(); ?>">
                                                        <?= htmlspecialchars($action->getName()); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_sdg_id">SDG</label>
                                            <select class="form-control" id="edit_sdg_id" name="sdg_id" required>
                                                <option value="">Select an SDG</option>
                                                <?php foreach ($sdgs as $sdg): ?>
                                                    <option value="<?= $sdg->getId(); ?>" data-color="<?= $sdg->getColorHex(); ?>">
                                                        SDG <?= $sdg->getSdgNumber(); ?>: <?= htmlspecialchars($sdg->getTitle()); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_impact_weight">Impact Weight</label>
                                            <input type="number" step="0.01" min="0.1" max="2.0" class="form-control" 
                                                   id="edit_impact_weight" name="impact_weight" required>
                                            <small class="form-text text-muted">
                                                Weight between 0.1 and 2.0 (default: 1.0). 
                                                Higher weight means greater impact on this SDG.
                                            </small>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update Mapping</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                    // Function to handle edit mapping
                    function editMapping(mappingId, actionId, sdgId, impactWeight, actionName, sdgTitle) {
                        // Remplir le formulaire d'édition
                        document.getElementById('edit_mapping_id').value = mappingId;
                        document.getElementById('edit_action_id').value = actionId;
                        document.getElementById('edit_sdg_id').value = sdgId;
                        document.getElementById('edit_impact_weight').value = impactWeight;
                        
                        // Afficher le modal d'édition
                        $('#editMappingModal').modal('show');
                    }

                    // Function to handle delete mapping
                    function deleteMapping(id, mappingName) {
                        if (confirm(`Are you sure you want to delete mapping: "${mappingName}"?`)) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = 'list_action_sdg_mappings.php';
                            
                            const actionInput = document.createElement('input');
                            actionInput.type = 'hidden';
                            actionInput.name = 'action_type';
                            actionInput.value = 'delete_mapping';
                            
                            const idInput = document.createElement('input');
                            idInput.type = 'hidden';
                            idInput.name = 'mapping_id';
                            idInput.value = id;
                            
                            form.appendChild(actionInput);
                            form.appendChild(idInput);
                            document.body.appendChild(form);
                            form.submit();
                        }
                    }

                    // Améliorer l'UX des selects
                    document.addEventListener('DOMContentLoaded', function() {
                        // Colorer les options SDG dans les deux modals
                        const sdgSelects = ['sdg_id', 'edit_sdg_id'];
                        
                        sdgSelects.forEach(selectId => {
                            const select = document.getElementById(selectId);
                            if (select) {
                                Array.from(select.options).forEach(option => {
                                    if (option.value && option.dataset.color) {
                                        option.style.backgroundColor = option.dataset.color;
                                        option.style.color = '#ffffff';
                                        option.style.fontWeight = 'bold';
                                        option.style.padding = '8px';
                                    }
                                });
                            }
                        });

                        // Afficher les messages de succès/erreur dans des alertes
                        <?php if (!empty($jsSuccessMessage)): ?>
                            alert('<?= addslashes($jsSuccessMessage) ?>');
                        <?php endif; ?>
                        
                        <?php if (!empty($jsErrorMessage)): ?>
                            alert('Error: <?= addslashes($jsErrorMessage) ?>');
                        <?php endif; ?>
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

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

</body>
</html>