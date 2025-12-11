<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../../controller/CommunityController.php';
require_once __DIR__ . '/../../controller/CommunityMemberController.php';
require_once __DIR__ . '/../../model/Community.php';

$communityController = new CommunityController();
$memberController = new CommunityMemberController();

// Handle CRUD operations
$message = '';
$message_type = '';

if ($_POST) {
    try {
        // Create Community
        if (isset($_POST['create_community'])) {
            $community = new Community(
                null,
                $_POST['name'],
                $_POST['description'],
                $_POST['type'],
                $_POST['country'],
                $_POST['city'],
                $_POST['latitude'] ?: 0,
                $_POST['longitude'] ?: 0,
                $_SESSION['admin_id'],
                null,
                0,
                0
            );
            
            $result = $communityController->createCommunity($community);
            
            if ($result) {
                $message = "Community created successfully!";
                $message_type = "success";
            } else {
                throw new Exception("Failed to create community.");
            }
        }
        
        // Update Community
        if (isset($_POST['update_community'])) {
            $community = new Community(
                $_POST['community_id'],
                $_POST['name'],
                $_POST['description'],
                $_POST['type'],
                $_POST['country'],
                $_POST['city'],
                $_POST['latitude'] ?: 0,
                $_POST['longitude'] ?: 0,
                null, // created_by shouldn't be updated
                null,
                0, // These would be calculated
                0
            );
            
            $result = $communityController->updateCommunity($community);
            
            if ($result) {
                $message = "Community updated successfully!";
                $message_type = "success";
            } else {
                throw new Exception("Failed to update community.");
            }
        }
        
        // Delete Community
        if (isset($_POST['delete_community'])) {
            $result = $communityController->deleteCommunity($_POST['community_id']);
            
            if ($result) {
                $message = "Community deleted successfully!";
                $message_type = "success";
            } else {
                throw new Exception("Failed to delete community.");
            }
        }
        
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = "error";
    }
    
    // Refresh the page to show updated data
    header("Location: communities.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit();
}

// Get message from URL if redirected
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'info';
}

// Get all communities for listing
$communities = $communityController->getAllCommunities();

// Get community details for editing
$edit_community = null;
if (isset($_GET['edit_id'])) {
    $edit_community = $communityController->getCommunityById($_GET['edit_id']);
}

// Get community details for viewing
$view_community = null;
if (isset($_GET['view_id'])) {
    $view_community = $communityController->getCommunityById($_GET['view_id']);
    if ($view_community) {
        $community_members = $memberController->getCommunityMembers($_GET['view_id']);
    }
}
?>

<?php if ($view_community): ?>
<div class="modal fade show" id="viewCommunityModal" tabindex="-1" role="dialog" aria-labelledby="viewCommunityModalLabel" aria-hidden="true" style="display: block; padding-right: 17px;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewCommunityModalLabel">Community Details - <?php echo htmlspecialchars($view_community->getName()); ?></h5>
                <a href="communities.php" class="close">
                    <span aria-hidden="true">×</span>
                </a>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Basic Information</h6>
                        <table class="table table-bordered">
                            <tr>
                                <th>ID:</th>
                                <td><?php echo $view_community->getId(); ?></td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td><?php echo htmlspecialchars($view_community->getName()); ?></td>
                            </tr>
                            <tr>
                                <th>Type:</th>
                                <td>
                                    <span class="badge badge-<?php 
                                        switch($view_community->getType()) {
                                            case 'school': echo 'primary'; break;
                                            case 'business': echo 'success'; break;
                                            case 'neighborhood': echo 'warning'; break;
                                            case 'ngo': echo 'info'; break;
                                            default: echo 'secondary';
                                        }
                                    ?>">
                                        <?php echo ucfirst($view_community->getType()); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Location:</th>
                                <td><?php echo htmlspecialchars($view_community->getCity() . ', ' . $view_community->getCountry()); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Statistics</h6>
                        <table class="table table-bordered">
                            <tr>
                                <th>Total Members:</th>
                                <td><?php echo $view_community->getTotalMembers(); ?></td>
                            </tr>
                            <tr>
                                <th>Total Points:</th>
                                <td><?php echo $view_community->getTotalPoints(); ?></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge badge-<?php echo $view_community->getTotalMembers() > 0 ? 'success' : 'secondary'; ?>">
                                        <?php echo $view_community->getTotalMembers() > 0 ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td><?php echo date('M j, Y g:i A', strtotime($view_community->getCreatedAt())); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <h6>Description</h6>
                        <div class="card">
                            <div class="card-body">
                                <?php echo htmlspecialchars($view_community->getDescription()); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($community_members)): ?>
                <div class="row mt-4">
                    <div class="col-12">
                        <h6>Community Members (<?php echo count($community_members); ?>)</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th>Points</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($community_members as $member): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($member['username']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $member['role'] == 'admin' ? 'warning' : 'secondary'; ?>">
                                                <?php echo ucfirst($member['role']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $member['total_points']; ?></td>
                                        <td><?php echo date('M j, Y', strtotime($member['joined_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <a href="communities.php" class="btn btn-secondary">Close</a>
                <a href="communities.php?edit_id=<?php echo $view_community->getId(); ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show"></div>
<?php endif; ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SDG Tracker Admin - Communities Management</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <!-- Sidebar -->
<?php include 'sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <!-- Topbar -->
<?php include 'topbar.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Communities Management</h1>
                        <button class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#createCommunityModal">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Add New Community
                        </button>
                    </div>

                    <!-- Display Messages -->
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type === 'error' ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Statistics Cards -->
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Communities</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($communities); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ... other stat cards ... -->
                    </div>

                    <!-- Communities Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">All Communities</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Type</th>
                                            <th>Location</th>
                                            <th>Members</th>
                                            <th>Points</th>
                                            <th>Status</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($communities)): ?>
                                            <?php foreach ($communities as $community): ?>
                                                <tr>
                                                    <td><?php echo $community->getId(); ?></td>
                                                    <td><?php echo htmlspecialchars($community->getName()); ?></td>
                                                    <td>
                                                        <span class="badge badge-<?php 
                                                            switch($community->getType()) {
                                                                case 'school': echo 'primary'; break;
                                                                case 'business': echo 'success'; break;
                                                                case 'neighborhood': echo 'warning'; break;
                                                                case 'ngo': echo 'info'; break;
                                                                default: echo 'secondary';
                                                            }
                                                        ?>">
                                                            <?php echo ucfirst($community->getType()); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($community->getCity() . ', ' . $community->getCountry()); ?></td>
                                                    <td><?php echo $community->getTotalMembers(); ?></td>
                                                    <td><?php echo $community->getTotalPoints(); ?></td>
                                                    <td>
                                                        <span class="badge badge-<?php echo $community->getTotalMembers() > 0 ? 'success' : 'secondary'; ?>">
                                                            <?php echo $community->getTotalMembers() > 0 ? 'Active' : 'Inactive'; ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo date('M j, Y', strtotime($community->getCreatedAt())); ?></td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="communities.php?view_id=<?php echo $community->getId(); ?>" 
                                                               class="btn btn-sm btn-info" title="View">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="communities.php?edit_id=<?php echo $community->getId(); ?>" 
                                                               class="btn btn-sm btn-warning" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <form method="POST" style="display: inline;" 
                                                                  onsubmit="return confirm('Are you sure you want to delete this community? This action cannot be undone.');">
                                                                <input type="hidden" name="community_id" value="<?php echo $community->getId(); ?>">
                                                                <button type="submit" name="delete_community" class="btn btn-sm btn-danger" title="Delete">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="9" class="text-center">No communities found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer -->
            <!-- Footer -->
            <?php include 'footer.php'; ?>
        </div>
    </div>

    <!-- Create Community Modal -->
    <div class="modal fade" id="createCommunityModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Community</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Community Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">Type *</label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="school">School</option>
                                        <option value="business">Business</option>
                                        <option value="neighborhood">Neighborhood</option>
                                        <option value="ngo">NGO</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="country">Country *</label>
                                    <input type="text" class="form-control" id="country" name="country" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="city">City *</label>
                                    <input type="text" class="form-control" id="city" name="city" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="latitude">Latitude</label>
                                    <input type="number" step="any" class="form-control" id="latitude" name="latitude">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="longitude">Longitude</label>
                                    <input type="number" step="any" class="form-control" id="longitude" name="longitude">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="create_community" class="btn btn-primary">Create Community</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Community Modal -->
    <?php if ($edit_community): ?>
    <div class="modal fade show" id="editCommunityModal" tabindex="-1" role="dialog" aria-labelledby="editCommunityModalLabel" aria-hidden="true" style="display: block; padding-right: 17px;">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCommunityModalLabel">Edit Community</h5>
                    <a href="communities.php" class="close">
                        <span aria-hidden="true">×</span>
                    </a>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="community_id" value="<?php echo $edit_community->getId(); ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_name">Community Name *</label>
                                    <input type="text" class="form-control" id="edit_name" name="name" value="<?php echo htmlspecialchars($edit_community->getName()); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_type">Type *</label>
                                    <select class="form-control" id="edit_type" name="type" required>
                                        <option value="school" <?php echo $edit_community->getType() == 'school' ? 'selected' : ''; ?>>School</option>
                                        <option value="business" <?php echo $edit_community->getType() == 'business' ? 'selected' : ''; ?>>Business</option>
                                        <option value="neighborhood" <?php echo $edit_community->getType() == 'neighborhood' ? 'selected' : ''; ?>>Neighborhood</option>
                                        <option value="ngo" <?php echo $edit_community->getType() == 'ngo' ? 'selected' : ''; ?>>NGO</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="edit_description">Description *</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3" required><?php echo htmlspecialchars($edit_community->getDescription()); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_country">Country *</label>
                                    <input type="text" class="form-control" id="edit_country" name="country" value="<?php echo htmlspecialchars($edit_community->getCountry()); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_city">City *</label>
                                    <input type="text" class="form-control" id="edit_city" name="city" value="<?php echo htmlspecialchars($edit_community->getCity()); ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_latitude">Latitude</label>
                                    <input type="number" step="any" class="form-control" id="edit_latitude" name="latitude" value="<?php echo $edit_community->getLatitude(); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_longitude">Longitude</label>
                                    <input type="number" step="any" class="form-control" id="edit_longitude" name="longitude" value="<?php echo $edit_community->getLongitude(); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="communities.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" name="update_community" class="btn btn-primary">Update Community</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal-backdrop fade show"></div>
    <?php endif; ?>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "pageLength": 25,
                "order": [[ 0, "desc" ]]
            });
        });
    </script>
</body>
</html>