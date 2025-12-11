<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../../controller/CommunityChallengeController.php';
require_once __DIR__ . '/../../controller/CommunityController.php';
require_once __DIR__ . '/../../controller/CommunityMemberController.php';

$challengeController = new CommunityChallengeController();
$communityController = new CommunityController();
$memberController = new CommunityMemberController();

$community_id = isset($_GET['community_id']) ? intval($_GET['community_id']) : 0;
$community = $communityController->getCommunityById($community_id);

// Check if user is member and has permission
if (!$community || !$memberController->isMember($_SESSION['user_id'], $community_id)) {
    header("Location: communities.php");
    exit();
}

if ($_POST) {
    $challenge = new CommunityChallenge(
        null,
        $community_id,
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
        header("Location: community-detail.php?id=" . $community_id . "&message=Challenge created successfully!");
        exit();
    } else {
        $error_message = "Failed to create challenge. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Challenge - SDG Tracker</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link href="css/templatemo-topic-listing.css" rel="stylesheet">
</head>
<body>
    <main>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <i class="bi-globe"></i>
                    <span>SDG Tracker</span>
                </a>
            </div>
        </nav>

        <section class="section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-12">
                        <div class="custom-block bg-white shadow-lg">
                            <div class="d-flex align-items-center mb-4">
                                <a href="community-detail.php?id=<?php echo $community_id; ?>" class="btn btn-outline-secondary me-3">
                                    <i class="bi-arrow-left"></i> Back
                                </a>
                                <div>
                                    <h2 class="mb-0">Create New Challenge</h2>
                                    <p class="text-muted mb-0">For <?php echo htmlspecialchars($community->getName()); ?></p>
                                </div>
                            </div>
                            
                            <?php if (isset($error_message)): ?>
                                <div class="alert alert-danger"><?php echo $error_message; ?></div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Challenge Title *</label>
                                    <input type="text" class="form-control" id="title" name="title" required 
                                           placeholder="e.g., Save 1000kg of CO₂ this month">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" required
                                              placeholder="Describe the challenge goals and how members can participate..."></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="target_type" class="form-label">What should we track? *</label>
                                        <select class="form-control" id="target_type" name="target_type" required>
                                            <option value="points">Total Points Earned</option>
                                            <option value="co2_saved">CO₂ Saved (kg)</option>
                                            <option value="water_saved">Water Saved (liters)</option>
                                            <option value="actions_count">Number of Actions</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="target_value" class="form-label">Target Value *</label>
                                        <input type="number" class="form-control" id="target_value" name="target_value" 
                                               step="0.01" min="1" required placeholder="e.g., 1000">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="start_date" class="form-label">Start Date *</label>
                                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="end_date" class="form-label">End Date *</label>
                                        <input type="date" class="form-control" id="end_date" name="end_date" required>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="community-detail.php?id=<?php echo $community_id; ?>" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Create Challenge</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Set minimum dates
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('start_date').min = today;
        document.getElementById('end_date').min = today;
        
        // Set default start date to today
        document.getElementById('start_date').value = today;
        
        // Set default end date to 30 days from now
        const endDate = new Date();
        endDate.setDate(endDate.getDate() + 30);
        document.getElementById('end_date').value = endDate.toISOString().split('T')[0];
    </script>
</body>
</html>