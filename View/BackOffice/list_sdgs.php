<?php
require_once '../../Controller/SdgsController.php';

$controller = new SdgsController();

// Variables pour les messages
$successMessage = '';
$errorMessage = '';

// Récupérer le terme de recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Gérer les opérations CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // AJOUT de SDG
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'add_sdg') {
        $sdgNumber = (int)$_POST['sdg_number'];
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $colorHex = trim($_POST['color_hex']);
        
        // Check if SDG number or title already exists by getting all SDGs
        $allSdgs = $controller->getAllSdgs();
        $numberExists = false;
        $titleExists = false;
        
        // First, check all SDGs for duplicates
        foreach ($allSdgs as $existingSdg) {
            if ($existingSdg->getSdgNumber() === $sdgNumber) {
                $numberExists = true;
            }
            if (strtolower($existingSdg->getTitle()) === strtolower($title)) {
                $titleExists = true;
            }
        }
        
        // Now check which error to show
        if ($numberExists && $titleExists) {
            $errorMessage = 'SDG number "' . $sdgNumber . '" and title "' . $title . '" already exist!';
        } elseif ($numberExists) {
            $errorMessage = 'SDG number "' . $sdgNumber . '" already exists!';
        } elseif ($titleExists) {
            $errorMessage = 'SDG title "' . $title . '" already exists!';
        } else {
            // Create SDG object and add it
            $sdg = new Sdgs(0, $sdgNumber, $title, $description, $colorHex);
            
            if ($controller->addSdg($sdg)) {
                $successMessage = 'added';
            } else {
                $errorMessage = 'Failed to add SDG!';
            }
        }
    }
    
    // MISE À JOUR de SDG
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'update_sdg') {
        $id = (int)$_POST['id'];
        $sdgNumber = (int)$_POST['sdg_number'];
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $colorHex = trim($_POST['color_hex']);
        
        // Check if SDG number or title already exists (excluding current SDG)
        $allSdgs = $controller->getAllSdgs();
        $numberExists = false;
        $titleExists = false;
        
        foreach ($allSdgs as $existingSdg) {
            // Skip the current SDG being edited
            if ($existingSdg->getId() == $id) {
                continue;
            }
            
            if ($existingSdg->getSdgNumber() === $sdgNumber) {
                $numberExists = true;
            }
            if (strtolower($existingSdg->getTitle()) === strtolower($title)) {
                $titleExists = true;
            }
        }
        
        // Now check which error to show
        if ($numberExists && $titleExists) {
            $errorMessage = 'SDG number "' . $sdgNumber . '" and title "' . $title . '" already exist!';
        } elseif ($numberExists) {
            $errorMessage = 'SDG number "' . $sdgNumber . '" already exists!';
        } elseif ($titleExists) {
            $errorMessage = 'SDG title "' . $title . '" already exists!';
        } else {
            // Create SDG object and update it
            $sdg = new Sdgs($id, $sdgNumber, $title, $description, $colorHex);
            
            if ($controller->updateSdg($sdg)) {
                $successMessage = 'updated';
            } else {
                $errorMessage = 'Failed to update SDG!';
            }
        }
    }
    
    // SUPPRESSION de SDG
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'delete_sdg') {
        $id = (int)$_POST['id'];
        
        // Get SDG details before deletion for the message
        $sdg = $controller->getSdgById($id);
        $sdgTitle = $sdg ? $sdg->getTitle() : 'Unknown SDG';
        
        if ($controller->deleteSdg($id)) {
            $successMessage = 'deleted';
        } else {
            $errorMessage = 'Cannot delete SDG "' . $sdgTitle . '"!';
        }
    }
}

// Récupérer les SDGs avec recherche si applicable
if (!empty($search)) {
    // Check if search is numeric (could be ID or SDG number)
    if (is_numeric($search)) {
        $searchId = (int)$search;
        // Try to search by ID first
        $sdgById = $controller->getSdgById($searchId);
        if ($sdgById) {
            $sdgs = [$sdgById];
        } else {
            // If not found by ID, search by SDG number using the existing search method
            $sdgs = $controller->searchSdgs($search);
        }
    } else {
        // Search by title only using the existing search method
        $sdgs = $controller->searchSdgs($search);
    }
} else {
    $sdgs = $controller->getAllSdgs();
}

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
    header('Location: list_sdgs.php' . $queryString);
    exit();
}

// Récupérer les messages
$success = isset($_GET['success']) ? $_GET['success'] : '';

// Get error message from session if it exists
session_start();
$error = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
$formData = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : null;

// Clear the session data after reading it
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

    <title>SDG Tracker Admin - SDGs</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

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
                            <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Search by ID, number or title..."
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
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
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

                    <!-- Add SDG Button -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Sustainable Development Goals (SDGs)</h1>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addSdgModal">
                            <i class="fas fa-plus"></i> Add New SDG
                        </button>
                    </div>

                    <!-- SDGs Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">All SDGs</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>SDG Number</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Color</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($sdgs)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <?php if (!empty($search)): ?>
                                                        <i class="fas fa-search fa-2x text-muted mb-2"></i><br>
                                                        No SDGs found for "<?= htmlspecialchars($search) ?>"
                                                    <?php else: ?>
                                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i><br>
                                                        No SDGs available
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($sdgs as $sdg) : ?>
                                            <tr>
                                                <td><?= htmlspecialchars($sdg->getId()); ?></td>
                                                <td><?= htmlspecialchars($sdg->getSdgNumber()); ?></td>
                                                <td><?= htmlspecialchars($sdg->getTitle()); ?></td>
                                                <td><?= htmlspecialchars($sdg->getDescription()); ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="color-preview mr-2" 
                                                             style="width: 20px; height: 20px; background-color: <?= htmlspecialchars($sdg->getColorHex()); ?>; border-radius: 3px;"></div>
                                                        <?= htmlspecialchars($sdg->getColorHex()); ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <!-- Edit Button -->
                                                        <button type="button" class="btn btn-primary btn-sm" 
                                                                onclick="editSdg(<?= $sdg->getId(); ?>)"
                                                                title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        
                                                        <!-- Delete Button -->
                                                        <button type="button" class="btn btn-danger btn-sm" 
                                                                onclick="deleteSdg(<?= $sdg->getId(); ?>, '<?= addslashes($sdg->getTitle()); ?>')"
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

                    <!-- Add SDG Modal -->
                    <div class="modal fade" id="addSdgModal" tabindex="-1" role="dialog" aria-labelledby="addSdgModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addSdgModalLabel">Add New SDG</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addSdgForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="action_type" value="add_sdg">
                                        <div class="form-group">
                                            <label for="sdg_number">SDG Number</label>
                                            <input type="number" class="form-control" id="sdg_number" name="sdg_number" required min="1" max="17"
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'add_sdg' && isset($formData['sdg_number'])) ? htmlspecialchars($formData['sdg_number']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="title">Title</label>
                                            <input type="text" class="form-control" id="title" name="title" required
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'add_sdg' && isset($formData['title'])) ? htmlspecialchars($formData['title']) : '' ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea class="form-control" id="description" name="description" rows="3" required><?= (isset($formData['action_type']) && $formData['action_type'] === 'add_sdg' && isset($formData['description'])) ? htmlspecialchars($formData['description']) : '' ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="color_hex">Color (Hex)</label>
                                            <input type="color" class="form-control" id="color_hex" name="color_hex" required 
                                                   value="<?= (isset($formData['action_type']) && $formData['action_type'] === 'add_sdg' && isset($formData['color_hex'])) ? htmlspecialchars($formData['color_hex']) : '#000000' ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Add SDG</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit SDG Modal -->
                    <div class="modal fade" id="editSdgModal" tabindex="-1" role="dialog" aria-labelledby="editSdgModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editSdgModalLabel">Edit SDG</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="editSdgForm" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="action_type" value="update_sdg">
                                        <input type="hidden" id="edit_id" name="id">
                                        <div class="form-group">
                                            <label for="edit_sdg_number">SDG Number</label>
                                            <input type="number" class="form-control" id="edit_sdg_number" name="sdg_number" required min="1" max="17">
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_title">Title</label>
                                            <input type="text" class="form-control" id="edit_title" name="title" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_description">Description</label>
                                            <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_color_hex">Color (Hex)</label>
                                            <input type="color" class="form-control" id="edit_color_hex" name="color_hex" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update SDG</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                    // Function to handle edit SDG
                    function editSdg(id) {
                        fetch(`../../Controller/SdgsController.php?action=get&id=${id}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    const sdg = data.data;
                                    document.getElementById('edit_id').value = sdg.id;
                                    document.getElementById('edit_sdg_number').value = sdg.sdg_number;
                                    document.getElementById('edit_title').value = sdg.title;
                                    document.getElementById('edit_description').value = sdg.description;
                                    document.getElementById('edit_color_hex').value = sdg.color_hex;
                                    
                                    $('#editSdgModal').modal('show');
                                } else {
                                    alert('Failed to fetch SDG data: ' + data.message);
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('An error occurred while fetching SDG data');
                            });
                    }

                    // Function to handle delete SDG
                    function deleteSdg(id, title) {
                        if (confirm(`Are you sure you want to delete SDG: "${title}"?`)) {
                            // Create and submit delete form
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = '';
                            
                            const actionInput = document.createElement('input');
                            actionInput.type = 'hidden';
                            actionInput.name = 'action_type';
                            actionInput.value = 'delete_sdg';
                            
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
                                    alert('SDG added successfully!');
                                    break;
                                case 'updated':
                                    alert('SDG updated successfully!');
                                    break;
                                case 'deleted':
                                    alert('SDG deleted successfully!');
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
                                <?php if ($formData['action_type'] === 'add_sdg'): ?>
                                    $('#addSdgModal').modal('show');
                                <?php elseif ($formData['action_type'] === 'update_sdg'): ?>
                                    // For update, populate the edit form
                                    document.getElementById('edit_id').value = '<?= $formData["id"] ?? "" ?>';
                                    document.getElementById('edit_sdg_number').value = '<?= $formData["sdg_number"] ?? "" ?>';
                                    document.getElementById('edit_title').value = '<?= addslashes($formData["title"] ?? "") ?>';
                                    document.getElementById('edit_description').value = '<?= addslashes($formData["description"] ?? "") ?>';
                                    document.getElementById('edit_color_hex').value = '<?= $formData["color_hex"] ?? "#000000" ?>';
                                    $('#editSdgModal').modal('show');
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        // Auto-close modals if there were success messages
                        if (success) {
                            $('#addSdgModal').modal('hide');
                            $('#editSdgModal').modal('hide');
                            document.getElementById('addSdgForm').reset();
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
            <!-- End of Footer -->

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