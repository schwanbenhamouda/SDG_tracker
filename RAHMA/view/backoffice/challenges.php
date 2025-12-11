<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../../controller/CommunityChallengeController.php';
require_once __DIR__ . '/../../controller/CommunityController.php';

$challengeController = new CommunityChallengeController();
$communityController = new CommunityController();

$message = '';
$message_type = '';

if ($_POST) {
    try {
        if (isset($_POST['create_challenge'])) {
            $challenge = new CommunityChallenge(
                null,
                $_POST['community_id'],
                $_POST['title'],
                $_POST['description'],
                $_POST['target_type'],
                floatval($_POST['target_value']),
                0,
                $_POST['start_date'],
                $_POST['end_date'],
                true
            );
            
            if ($challengeController->createChallenge($challenge)) {
                $message = "Challenge created successfully!";
                $message_type = "success";
            }
        }
        
        if (isset($_POST['update_challenge'])) {
            $challenge = new CommunityChallenge(
                $_POST['challenge_id'],
                $_POST['community_id'],
                $_POST['title'],
                $_POST['description'],
                $_POST['target_type'],
                floatval($_POST['target_value']),
                floatval($_POST['current_value']),
                $_POST['start_date'],
                $_POST['end_date'],
                isset($_POST['is_active'])
            );
            
            if ($challengeController->updateChallenge($challenge)) {
                $message = "Challenge updated successfully!";
                $message_type = "success";
            }
        }
        
        if (isset($_POST['delete_challenge'])) {
            if ($challengeController->deleteChallenge($_POST['challenge_id'])) {
                $message = "Challenge deleted successfully!";
                $message_type = "success";
            }
        }
        
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = "error";
    }
}

$challenges = $challengeController->getAllChallenges();
$communities = $communityController->getAllCommunities();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SDG Tracker Admin - Challenges Management</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <?php include 'topbar.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Community Challenges Management</h1>
                        <button class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#createChallengeModal">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Add New Challenge
                        </button>
                    </div>

                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type === 'error' ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Challenges Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">All Community Challenges</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Community</th>
                                            <th>Target Type</th>
                                            <th>Progress</th>
                                            <th>Status</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($challenges as $challenge): ?>
                                            <?php
                                            $progress = $challengeController->getChallengeProgress($challenge->getId());
                                            $community = $communityController->getCommunityById($challenge->getCommunityId());
                                            ?>
                                            <tr>
                                                <td><?php echo $challenge->getId(); ?></td>
                                                <td><?php echo htmlspecialchars($challenge->getTitle()); ?></td>
                                                <td><?php echo $community ? htmlspecialchars($community->getName()) : 'N/A'; ?></td>
                                                <td>
                                                    <span class="badge badge-info">
                                                        <?php echo ucfirst(str_replace('_', ' ', $challenge->getTargetType())); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar <?php echo $progress >= 100 ? 'bg-success' : 'bg-primary'; ?>" 
                                                             style="width: <?php echo $progress; ?>%">
                                                            <?php echo round($progress); ?>%
                                                        </div>
                                                    </div>
                                                    <small><?php echo $challenge->getCurrentValue(); ?>/<?php echo $challenge->getTargetValue(); ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge badge-<?php echo $challenge->getIsActive() ? 'success' : 'secondary'; ?>">
                                                        <?php echo $challenge->getIsActive() ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M j, Y', strtotime($challenge->getStartDate())); ?></td>
                                                <td><?php echo date('M j, Y', strtotime($challenge->getEndDate())); ?></td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editChallengeModal<?php echo $challenge->getId(); ?>">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="challenge_id" value="<?php echo $challenge->getId(); ?>">
                                                            <button type="submit" name="delete_challenge" class="btn btn-sm btn-danger" 
                                                                    onclick="return confirm('Are you sure you want to delete this challenge?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Edit Challenge Modal -->
                                            <div class="modal fade" id="editChallengeModal<?php echo $challenge->getId(); ?>" tabindex="-1" role="dialog">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Challenge</h5>
                                                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">×</span>
                                                            </button>
                                                        </div>
                                                        <form method="POST">
                                                            <div class="modal-body">
                                                                <input type="hidden" name="challenge_id" value="<?php echo $challenge->getId(); ?>">
                                                                
                                                                <div class="form-group">
                                                                    <label>Title *</label>
                                                                    <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($challenge->getTitle()); ?>" required>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                    <label>Description</label>
                                                                    <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($challenge->getDescription()); ?></textarea>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Community *</label>
                                                                            <select class="form-control" name="community_id" required>
                                                                                <?php foreach ($communities as $comm): ?>
                                                                                    <option value="<?php echo $comm->getId(); ?>" <?php echo $comm->getId() == $challenge->getCommunityId() ? 'selected' : ''; ?>>
                                                                                        <?php echo htmlspecialchars($comm->getName()); ?>
                                                                                    </option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Target Type *</label>
                                                                            <select class="form-control" name="target_type" required>
                                                                                <option value="points" <?php echo $challenge->getTargetType() == 'points' ? 'selected' : ''; ?>>Points</option>
                                                                                <option value="co2_saved" <?php echo $challenge->getTargetType() == 'co2_saved' ? 'selected' : ''; ?>>CO₂ Saved</option>
                                                                                <option value="water_saved" <?php echo $challenge->getTargetType() == 'water_saved' ? 'selected' : ''; ?>>Water Saved</option>
                                                                                <option value="actions_count" <?php echo $challenge->getTargetType() == 'actions_count' ? 'selected' : ''; ?>>Actions Count</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Target Value *</label>
                                                                            <input type="number" step="0.01" class="form-control" name="target_value" value="<?php echo $challenge->getTargetValue(); ?>" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Current Value</label>
                                                                            <input type="number" step="0.01" class="form-control" name="current_value" value="<?php echo $challenge->getCurrentValue(); ?>">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Start Date *</label>
                                                                            <input type="date" class="form-control" name="start_date" value="<?php echo $challenge->getStartDate(); ?>" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>End Date *</label>
                                                                            <input type="date" class="form-control" name="end_date" value="<?php echo $challenge->getEndDate(); ?>" required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-check">
                                                                    <input type="checkbox" class="form-check-input" name="is_active" id="is_active<?php echo $challenge->getId(); ?>" <?php echo $challenge->getIsActive() ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="is_active<?php echo $challenge->getId(); ?>">Active Challenge</label>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                                                                <button type="submit" name="update_challenge" class="btn btn-primary">Update Challenge</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <?php include 'footer.php'; ?>
        </div>
    </div>

    <!-- Create Challenge Modal -->
    <div class="modal fade" id="createChallengeModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Challenge</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Title *</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Community *</label>
                                    <select class="form-control" name="community_id" required>
                                        <option value="">Select Community</option>
                                        <?php foreach ($communities as $community): ?>
                                            <option value="<?php echo $community->getId(); ?>"><?php echo htmlspecialchars($community->getName()); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Target Type *</label>
                                    <select class="form-control" name="target_type" required>
                                        <option value="points">Points</option>
                                        <option value="co2_saved">CO₂ Saved</option>
                                        <option value="water_saved">Water Saved</option>
                                        <option value="actions_count">Actions Count</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Target Value *</label>
                            <input type="number" step="0.01" class="form-control" name="target_value" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Start Date *</label>
                                    <input type="date" class="form-control" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>End Date *</label>
                                    <input type="date" class="form-control" name="end_date" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="create_challenge" class="btn btn-primary">Create Challenge</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap & JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
</body>
</html>