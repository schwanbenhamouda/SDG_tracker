<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../../controller/CommunityPostController.php';
require_once __DIR__ . '/../../controller/CommunityController.php';

$postController = new CommunityPostController();
$communityController = new CommunityController();

// Initialize message variables to avoid undefined warnings
$message = '';
$message_type = '';

if ($_POST) {
    try {
        if (isset($_POST['delete_post'])) {
            if ($postController->deletePost($_POST['post_id'])) {
                $message = "Post deleted successfully!";
                $message_type = "success";
            } else {
                $message = "Failed to delete post.";
                $message_type = "error";
            }
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = "error";
    }
}

$posts = $postController->getAllPosts();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SDG Tracker Admin - Posts Management</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Community Posts Management</h1>
                    </div>

                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type === 'error' ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Rest of your code remains the same -->

                    <!-- Posts Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">All Community Posts</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Content Preview</th>
                                            <th>Community</th>
                                            <th>Author</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($posts as $post): ?>
                                            <?php
                                            $community = $communityController->getCommunityById($post->getCommunityId());
                                            ?>
                                            <tr>
                                                <td><?php echo $post->getId(); ?></td>
                                                <td><?php echo htmlspecialchars($post->getTitle() ?: 'No Title'); ?></td>
                                                <td>
                                                    <?php 
                                                    $content = $post->getContent();
                                                    echo strlen($content) > 100 ? substr($content, 0, 100) . '...' : $content;
                                                    ?>
                                                </td>
                                                <td><?php echo $community ? htmlspecialchars($community->getName()) : 'N/A'; ?></td>
                                                <td>User #<?php echo $post->getUserId(); ?></td>
                                                <td><?php echo date('M j, Y g:i A', strtotime($post->getCreatedAt())); ?></td>
                                                <td>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="post_id" value="<?php echo $post->getId(); ?>">
                                                        <button type="submit" name="delete_post" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Are you sure you want to delete this post?')">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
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