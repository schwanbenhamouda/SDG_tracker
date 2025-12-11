<?php
session_start();
require_once __DIR__ . '/../../../../Controller/UserController.php';
require_once __DIR__ . '/../../../../Controller/BadgeController.php';
require_once __DIR__ . '/../../../../Controller/UserBadgeController.php';
require_once __DIR__ . '/../../../../Controller/ChallengeController.php';
require_once __DIR__ . '/../../../../Controller/UserChallengeController.php';
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'Admin';
$_SESSION['role'] = 'admin';

$userController = new UserController();
$badgeController = new BadgeController();
$userBadgeController = new UserBadgeController();
$challengeController = new ChallengeController();
$userChallengeController = new UserChallengeController();

$message = '';
$messageType = '';

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'delete':
                    if (isset($_POST['user_id']) && $_POST['user_id'] != $_SESSION['user_id']) {
                        $userController->deleteUser($_POST['user_id']);
                        $message = "User deleted successfully!";
                        $messageType = "success";
                    } else {
                        $message = "You cannot delete your own account!";
                        $messageType = "danger";
                    }
                    break;
                
                case 'add':
                    $newUser = new User(
                        null,
                        $_POST['username'],
                        $_POST['email'],
                        password_hash($_POST['password'], PASSWORD_DEFAULT),
                        $_POST['role'],
                        $_POST['avatar_url'] ?? null,
                        $_POST['country'] ?? null,
                        $_POST['age_group'] ?? null
                    );
                    $userController->addUser($newUser);
                    $message = "User added successfully!";
                    $messageType = "success";
                    break;
                
                case 'update':
                    $user = $userController->getUserById($_POST['user_id']);
                    if ($user) {
                        $user->setUsername($_POST['username']);
                        $user->setEmail($_POST['email']);
                        $user->setRole($_POST['role']);
                        $user->setAvatarUrl($_POST['avatar_url'] ?? null);
                        $user->setCountry($_POST['country'] ?? null);
                        $user->setAgeGroup($_POST['age_group'] ?? null);
                        
                        if (!empty($_POST['password'])) {
                            $user->setPasswordHash(password_hash($_POST['password'], PASSWORD_DEFAULT));
                        }
                        
                        $userController->updateUser($user);
                        $message = "User updated successfully!";
                        $messageType = "success";
                    }
                    break;
                    
                case 'reset_password':
                    if (isset($_POST['user_id']) && !empty($_POST['new_password'])) {
                        $user = $userController->getUserById($_POST['user_id']);
                        if ($user) {
                            $user->setPasswordHash(password_hash($_POST['new_password'], PASSWORD_DEFAULT));
                            $userController->updateUser($user);
                            $message = "Password reset successfully!";
                            $messageType = "success";
                        }
                    }
                    break;

                case 'award_points':
                    if (isset($_POST['user_id']) && isset($_POST['points'])) {
                        $userController->addPointsToUser($_POST['user_id'], intval($_POST['points']));
                        $userBadgeController->checkAndAwardBadges($_POST['user_id']);
                        $message = "Points awarded successfully!";
                        $messageType = "success";
                    }
                    break;

                case 'award_badge':
                    if (isset($_POST['user_id']) && isset($_POST['badge_id'])) {
                        $userBadge = new UserBadge($_POST['user_id'], $_POST['badge_id']);
                        if ($userBadgeController->assignBadge($userBadge)) {
                            $message = "Badge awarded successfully!";
                            $messageType = "success";
                        } else {
                            $message = "User already has this badge!";
                            $messageType = "warning";
                        }
                    }
                    break;
            }
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
            $messageType = "danger";
        }
    }
}

// Get all users
$users = $userController->getAllUsers();
$totalUsers = count($users);
$adminCount = count(array_filter($users, fn($u) => $u['role'] === 'admin'));
$individualCount = count(array_filter($users, fn($u) => $u['role'] === 'individual'));
$businessCount = count(array_filter($users, fn($u) => $u['role'] === 'business'));
$communityCount = count(array_filter($users, fn($u) => $u['role'] === 'community'));

// Get gamification statistics
$totalPoints = array_sum(array_column($users, 'total_points'));
$allBadges = $badgeController->getAllBadges();
$totalBadgesAvailable = count($allBadges);

// Count total badges awarded
$totalBadgesAwarded = 0;
foreach ($users as $user) {
    $totalBadgesAwarded += $userBadgeController->getUserBadgeCount($user['id']);
}

// Get active users (users who logged in within last 7 days - simplified)
$activeUsers = $userController->getWeeklyLeaderboard(100);
$activeUsersCount = count($activeUsers);

// Get leaderboards
$globalLeaderboard = $userController->getLeaderboard(10);
$weeklyLeaderboard = $userController->getWeeklyLeaderboard(10);
$communityLeaderboard = $userController->getLeaderboard(10, 'community');

// Get challenges
$activeChallenges = $challengeController->getActiveChallenges();
$allChallenges = $challengeController->getAllChallenges();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin - User Management & Gamification</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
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

            <hr class="sidebar-divider my-0">

            <li class="nav-item active">
                <a class="nav-link" href="../../../../../SDG Tracker/View/BackOffice/index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">User Management</div>

            <li class="nav-item">
                <a class="nav-link" href="#usersSection">
                    <i class="fas fa-fw fa-users"></i>
                    <span>User Accounts</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Gamification</div>

            <li class="nav-item">
                <a class="nav-link" href="#gamificationSection">
                    <i class="fas fa-fw fa-trophy"></i>
                    <span>Points & Badges</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="#leaderboardSection">
                    <i class="fas fa-fw fa-chart-line"></i>
                    <span>Leaderboards</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="#challengesSection">
                    <i class="fas fa-fw fa-tasks"></i>
                    <span>Challenges</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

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
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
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
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard Overview</h1>
                        <button class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#addUserModal">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Add New User
                        </button>
                    </div>

                    <!-- Alert Messages -->
                    <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($message); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <!-- Content Row - User Statistics -->
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Users</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalUsers; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Points</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($totalPoints); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-star fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Badges Awarded</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalBadgesAwarded; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-medal fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Active Challenges</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($activeChallenges); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Management Section -->
                    <div id="usersSection" class="mb-4">
                        <h2 class="h4 mb-3 text-gray-800"><i class="fas fa-users mr-2"></i>User Accounts Management</h2>
                        
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">All Users</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Username</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Points</th>
                                                <th>Level</th>
                                                <th>Badges</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($users as $user): 
                                                $userBadges = $userBadgeController->getUserBadgeCount($user['id']);
                                                $userRank = $userController->getUserRank($user['id']);
                                            ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                                <td>
                                                    <img src="<?php echo htmlspecialchars($user['avatar_url'] ?? 'img/undraw_profile.svg'); ?>" 
                                                         class="rounded-circle mr-2" style="width: 30px; height: 30px;">
                                                    <?php echo htmlspecialchars($user['username']); ?>
                                                    <br><small class="text-muted">Rank: #<?php echo $userRank; ?></small>
                                                </td>
                                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                <td>
                                                    <?php
                                                    $badgeColor = 'primary';
                                                    if ($user['role'] === 'admin') $badgeColor = 'danger';
                                                    elseif ($user['role'] === 'business') $badgeColor = 'info';
                                                    elseif ($user['role'] === 'community') $badgeColor = 'warning';
                                                    ?>
                                                    <span class="badge badge-<?php echo $badgeColor; ?>">
                                                        <?php echo htmlspecialchars($user['role']); ?>
                                                    </span>
                                                </td>
                                                <td><strong><?php echo number_format($user['total_points'] ?? 0); ?></strong> pts</td>
                                                <td>
                                                    <?php
                                                    $levelColor = 'secondary';
                                                    $levelIcon = '🥉';
                                                    if ($user['current_level'] === 'gold') {
                                                        $levelColor = 'warning';
                                                        $levelIcon = '🥇';
                                                    } elseif ($user['current_level'] === 'silver') {
                                                        $levelColor = 'light';
                                                        $levelIcon = '🥈';
                                                    }
                                                    ?>
                                                    <span class="badge badge-<?php echo $levelColor; ?>">
                                                        <?php echo $levelIcon . ' ' . ucfirst($user['current_level']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-success"><?php echo $userBadges; ?> badges</span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-success btn-sm award-points" 
                                                        data-id="<?php echo $user['id']; ?>"
                                                        data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                                        data-toggle="modal" data-target="#awardPointsModal"
                                                        title="Award Points">
                                                        <i class="fas fa-star"></i>
                                                    </button>
                                                    <button class="btn btn-warning btn-sm award-badge" 
                                                        data-id="<?php echo $user['id']; ?>"
                                                        data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                                        data-toggle="modal" data-target="#awardBadgeModal"
                                                        title="Award Badge">
                                                        <i class="fas fa-medal"></i>
                                                    </button>
                                                    <button class="btn btn-info btn-sm edit-user" 
                                                        data-id="<?php echo $user['id']; ?>"
                                                        data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                                        data-email="<?php echo htmlspecialchars($user['email']); ?>"
                                                        data-role="<?php echo htmlspecialchars($user['role']); ?>"
                                                        data-toggle="modal" data-target="#editUserModal"
                                                        title="Edit User">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gamification Section -->
                    <div id="gamificationSection" class="mb-4">
                        <h2 class="h4 mb-3 text-gray-800"><i class="fas fa-trophy mr-2"></i>Gamification System</h2>
                        
                        <div class="row">
                            <!-- Available Badges -->
                            <div class="col-lg-6 mb-4">
                                <div class="card shadow h-100">
                                    <div class="card-header py-3 bg-warning text-white">
                                        <h6 class="m-0 font-weight-bold"><i class="fas fa-medal"></i> Available Badges (<?php echo $totalBadgesAvailable; ?>)</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Badge</th>
                                                        <th>Points Required</th>
                                                        <th>SDG Category</th>
                                                        <th>Awarded</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($allBadges as $badge): 
                                                        // Count how many users have this badge
                                                        $sql = "SELECT COUNT(*) as count FROM user_badges WHERE badge_id = :badge_id";
                                                        $stmt = $pdo->prepare($sql);
                                                        $stmt->execute([':badge_id' => $badge['id']]);
                                                        $badgeCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?php if ($badge['icon_url']): ?>
                                                                <img src="<?php echo htmlspecialchars($badge['icon_url']); ?>" style="width: 20px; height: 20px;" class="mr-1">
                                                            <?php endif; ?>
                                                            <strong><?php echo htmlspecialchars($badge['name']); ?></strong>
                                                            <br><small class="text-muted"><?php echo htmlspecialchars($badge['description']); ?></small>
                                                        </td>
                                                        <td><?php echo number_format($badge['points_required']); ?> pts</td>
                                                        <td><span class="badge badge-info"><?php echo htmlspecialchars($badge['sdg_category'] ?? 'General'); ?></span></td>
                                                        <td><span class="badge badge-success"><?php echo $badgeCount; ?> users</span></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Level Distribution -->
                            <div class="col-lg-6 mb-4">
                                <div class="card shadow h-100">
                                    <div class="card-header py-3 bg-info text-white">
                                        <h6 class="m-0 font-weight-bold"><i class="fas fa-layer-group"></i> Level Distribution</h6>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                        $bronzeCount = count(array_filter($users, fn($u) => ($u['current_level'] ?? 'bronze') === 'bronze'));
                                        $silverCount = count(array_filter($users, fn($u) => ($u['current_level'] ?? 'bronze') === 'silver'));
                                        $goldCount = count(array_filter($users, fn($u) => ($u['current_level'] ?? 'bronze') === 'gold'));
                                        ?>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>🥉 Bronze (0-499 pts)</span>
                                                <strong><?php echo $bronzeCount; ?> users</strong>
                                            </div>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-secondary" style="width: <?php echo $totalUsers > 0 ? ($bronzeCount/$totalUsers)*100 : 0; ?>%"></div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>🥈 Silver (500-999 pts)</span>
                                                <strong><?php echo $silverCount; ?> users</strong>
                                            </div>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-light" style="width: <?php echo $totalUsers > 0 ? ($silverCount/$totalUsers)*100 : 0; ?>%"></div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>🥇 Gold (1000+ pts)</span>
                                                <strong><?php echo $goldCount; ?> users</strong>
                                            </div>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-warning" style="width: <?php echo $totalUsers > 0 ? ($goldCount/$totalUsers)*100 : 0; ?>%"></div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="text-center">
                                            <p class="mb-2"><strong>Average Points per User:</strong></p>
                                            <h4 class="text-info"><?php echo $totalUsers > 0 ? number_format($totalPoints / $totalUsers, 2) : 0; ?> pts</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Leaderboards Section -->
                    <div id="leaderboardSection" class="mb-4">
                        <h2 class="h4 mb-3 text-gray-800"><i class="fas fa-chart-line mr-2"></i>Leaderboards</h2>
                        
                        <div class="row">
                            <!-- Global Leaderboard -->
                            <div class="col-lg-4 mb-4">
                                <div class="card shadow">
                                    <div class="card-header py-3 bg-success text-white">
                                        <h6 class="m-0 font-weight-bold"><i class="fas fa-globe"></i> Global Leaderboard</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="list-group">
                                            <?php 
                                            $medals = ['🥇', '🥈', '🥉'];
                                            foreach ($globalLeaderboard as $index => $user): 
                                            ?>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="badge badge-<?php echo $index < 3 ? 'warning' : 'secondary'; ?>">
                                                        <?php echo $index < 3 ? $medals[$index] : '#'.($index+1); ?>
                                                    </span>
                                                    <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                                    <br><small class="text-muted"><?php echo ucfirst($user['current_level'] ?? 'bronze'); ?></small>
                                                </div>
                                                <span class="badge badge-success badge-pill"><?php echo number_format($user['total_points'] ?? 0); ?> pts</span>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Weekly Leaderboard -->
                            <div class="col-lg-4 mb-4">
                                <div class="card shadow">
                                    <div class="card-header py-3 bg-primary text-white">
                                        <h6 class="m-0 font-weight-bold"><i class="fas fa-calendar-week"></i> Weekly Leaderboard</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="list-group">
                                            <?php 
                                            foreach ($weeklyLeaderboard as $index => $user): 
                                            ?>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="badge badge-<?php echo $index < 3 ? 'warning' : 'secondary'; ?>">
                                                        <?php echo $index < 3 ? $medals[$index] : '#'.($index+1); ?>
                                                    </span>
                                                    <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                                </div>
                                                <span class="badge badge-primary badge-pill"><?php echo number_format($user['total_points'] ?? 0); ?> pts</span>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Community Leaderboard -->
                            <div class="col-lg-4 mb-4">
                                <div class="card shadow">
                                    <div class="card-header py-3 bg-warning text-white">
                                        <h6 class="m-0 font-weight-bold"><i class="fas fa-users"></i> Community Leaderboard</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="list-group">
                                            <?php 
                                            if (empty($communityLeaderboard)) {
                                                echo '<p class="text-muted text-center">No community users yet</p>';
                                            }
                                            foreach ($communityLeaderboard as $index => $user): 
                                            ?>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="badge badge-<?php echo $index < 3 ? 'warning' : 'secondary'; ?>">
                                                        <?php echo $index < 3 ? $medals[$index] : '#'.($index+1); ?>
                                                    </span>
                                                    <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                                </div>
                                                <span class="badge badge-warning badge-pill"><?php echo number_format($user['total_points'] ?? 0); ?> pts</span>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Challenges Section -->
                    <div id="challengesSection" class="mb-4">
                        <h2 class="h4 mb-3 text-gray-800"><i class="fas fa-tasks mr-2"></i>Active Challenges</h2>
                        
                        <div class="row">
                            <?php foreach ($activeChallenges as $challenge): ?>
                            <div class="col-lg-4 mb-4">
                                <div class="card shadow h-100 border-left-primary">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary"><?php echo htmlspecialchars($challenge['title']); ?></h5>
                                        <p class="card-text text-muted small"><?php echo htmlspecialchars($challenge['description']); ?></p>
                                        <hr>
                                        <div class="mb-2">
                                            <small class="text-muted">Target:</small>
                                            <strong><?php echo number_format($challenge['target_points']); ?> points</strong>
                                        </div>
                                        <div class="mb-2">
                                            <small class="text-muted">Reward:</small>
                                            <strong class="text-success"><?php echo number_format($challenge['reward_points']); ?> points</strong>
                                        </div>
                                        <div class="mb-2">
                                            <small class="text-muted">Ends:</small>
                                            <strong><?php echo date('M d, Y', strtotime($challenge['end_date'])); ?></strong>
                                        </div>
                                        <?php
                                        // Get participant count
                                        $sql = "SELECT COUNT(*) as count FROM user_challenges WHERE challenge_id = :id";
                                        $stmt = $pdo->prepare($sql);
                                        $stmt->execute([':id' => $challenge['id']]);
                                        $participants = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                                        ?>
                                        <div class="mt-3">
                                            <span class="badge badge-info"><?php echo $participants; ?> participants</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <?php if (empty($activeChallenges)): ?>
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle"></i> No active challenges at the moment
                                </div>
                            </div>
                            <?php endif; ?>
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
                        <span>Copyright &copy; SDG Tracker 2025</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="../logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-user-plus"></i> Add New User</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-user"></i> Username *</label>
                                    <input type="text" class="form-control" name="username" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-envelope"></i> Email *</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-lock"></i> Password *</label>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-user-tag"></i> Role *</label>
                                    <select class="form-control" name="role" required>
                                        <option value="individual">Individual</option>
                                        <option value="business">Business</option>
                                        <option value="community">Community</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-globe"></i> Country</label>
                                    <input type="text" class="form-control" name="country">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar"></i> Age Group</label>
                                    <select class="form-control" name="age_group">
                                        <option value="">Select Age Group</option>
                                        <option value="under_18">Under 18</option>
                                        <option value="18_25">18-25</option>
                                        <option value="26_35">26-35</option>
                                        <option value="36_50">36-50</option>
                                        <option value="over_50">Over 50</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Award Points Modal -->
    <div class="modal fade" id="awardPointsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="award_points">
                    <input type="hidden" name="user_id" id="award_points_user_id">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title"><i class="fas fa-star"></i> Award Points</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Award points to: <strong id="award_points_username"></strong></p>
                        <div class="form-group">
                            <label>Points to Award *</label>
                            <input type="number" class="form-control" name="points" min="1" required>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> User's level will be automatically updated if they reach the next threshold.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Award Points</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Award Badge Modal -->
    <div class="modal fade" id="awardBadgeModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="award_badge">
                    <input type="hidden" name="user_id" id="award_badge_user_id">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title"><i class="fas fa-medal"></i> Award Badge</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Award badge to: <strong id="award_badge_username"></strong></p>
                        <div class="form-group">
                            <label>Select Badge *</label>
                            <select class="form-control" name="badge_id" required>
                                <option value="">Choose a badge...</option>
                                <?php foreach ($allBadges as $badge): ?>
                                <option value="<?php echo $badge['id']; ?>">
                                    <?php echo htmlspecialchars($badge['name']); ?> 
                                    (<?php echo number_format($badge['points_required']); ?> pts required)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Award Badge</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title"><i class="fas fa-edit"></i> Edit User</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Username *</label>
                                    <input type="text" class="form-control" id="edit_username" name="username" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email *</label>
                                    <input type="email" class="form-control" id="edit_email" name="email" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" class="form-control" id="edit_password" name="password" placeholder="Leave blank to keep current">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Role *</label>
                                    <select class="form-control" id="edit_role" name="role" required>
                                        <option value="individual">Individual</option>
                                        <option value="business">Business</option>
                                        <option value="community">Community</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-info">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "order": [[ 4, "desc" ]],
                "pageLength": 10
            });

            $('.award-points').on('click', function() {
                $('#award_points_user_id').val($(this).data('id'));
                $('#award_points_username').text($(this).data('username'));
            });

            $('.award-badge').on('click', function() {
                $('#award_badge_user_id').val($(this).data('id'));
                $('#award_badge_username').text($(this).data('username'));
            });

            $('.edit-user').on('click', function() {
                $('#edit_user_id').val($(this).data('id'));
                $('#edit_username').val($(this).data('username'));
                $('#edit_email').val($(this).data('email'));
                $('#edit_role').val($(this).data('role'));
            });

            $('a[href^="#"]').on('click', function(event) {
                var target = $(this.getAttribute('href'));
                if(target.length) {
                    event.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 100
                    }, 1000);
                }
            });
        });
    </script>
</body>
</html>