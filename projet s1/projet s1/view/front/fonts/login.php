<!doctype html>
<html lang="en">
<?php
session_start();

require_once __DIR__ . '/../../controller/UserController.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Add your login logic here
    if (!empty($email) && !empty($password)) {
        // Verify user credentials
        // This is a basic example - adjust based on your UserController methods
        $_SESSION['user_email'] = $email;
        header('Location: index.html');
        exit;
    } else {
        $error = 'Please enter both email and password';
    }
}
?>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login - Topic Listing</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">
        <link href="css/templatemo-topic-listing.css" rel="stylesheet">
        <style>
            .login-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #13547a 0%, #80d0c7 100%);
            }
            .login-card {
                background: white;
                border-radius: 20px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.2);
                overflow: hidden;
                max-width: 900px;
                width: 100%;
                margin: 20px;
            }
            .login-left {
                background: linear-gradient(135deg, #13547a 0%, #1a6b8f 100%);
                padding: 60px 40px;
                color: white;
            }
            .login-right {
                padding: 60px 40px;
            }
            .login-logo {
                font-size: 48px;
                margin-bottom: 20px;
            }
            .form-control:focus {
                border-color: #80d0c7;
                box-shadow: 0 0 0 0.25rem rgba(128, 208, 199, 0.25);
            }
            .btn-login {
                background: #13547a;
                color: white;
                padding: 12px;
                border: none;
                border-radius: 8px;
                font-weight: 600;
                transition: all 0.3s;
            }
            .btn-login:hover {
                background: #1a6b8f;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(19, 84, 122, 0.3);
            }
            .social-login {
                display: flex;
                gap: 10px;
                margin-top: 20px;
            }
            .social-btn {
                flex: 1;
                padding: 10px;
                border: 2px solid #e9ecef;
                border-radius: 8px;
                background: white;
                cursor: pointer;
                transition: all 0.3s;
            }
            .social-btn:hover {
                border-color: #80d0c7;
                background: #f8f9fa;
            }
            .divider {
                display: flex;
                align-items: center;
                text-align: center;
                margin: 30px 0;
            }
            .divider::before,
            .divider::after {
                content: '';
                flex: 1;
                border-bottom: 1px solid #e9ecef;
            }
            .divider span {
                padding: 0 10px;
                color: #6c757d;
                font-size: 14px;
            }
            .feature-list {
                list-style: none;
                padding: 0;
                margin-top: 40px;
            }
            .feature-list li {
                padding: 15px 0;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }
            .feature-list li:last-child {
                border-bottom: none;
            }
            .feature-list i {
                margin-right: 15px;
                font-size: 24px;
                color: #80d0c7;
            }
        </style>
    </head>
    
    <body>
        <div class="login-container">
            <div class="login-card">
                <div class="row g-0">
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="login-left h-100">
                            <div class="login-logo">
                                <i class="bi-back"></i> Topic
                            </div>
                            <h2 class="mb-4">Welcome Back!</h2>
                            <p class="mb-4">Login to access your account and continue your journey with us.</p>
                            
                            <ul class="feature-list">
                                <li>
                                    <i class="bi-check-circle-fill"></i>
                                    <span>Access exclusive content</span>
                                </li>
                                <li>
                                    <i class="bi-check-circle-fill"></i>
                                    <span>Track your progress</span>
                                </li>
                                <li>
                                    <i class="bi-check-circle-fill"></i>
                                    <span>Connect with community</span>
                                </li>
                                <li>
                                    <i class="bi-check-circle-fill"></i>
                                    <span>Earn rewards & badges</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-lg-7">
                        <div class="login-right">
                            <div class="text-center mb-4 d-lg-none">
                                <h2><i class="bi-back"></i> Topic</h2>
                            </div>
                            
                            <h3 class="mb-2">Sign In</h3>
                            <p class="text-muted mb-4">Enter your credentials to access your account</p>
                            
                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php echo htmlspecialchars($error); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="login.php">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi-envelope"></i></span>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="your@email.com" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi-lock"></i></span>
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember">
                                        <label class="form-check-label" for="remember">
                                            Remember me
                                        </label>
                                    </div>
                                    <a href="#" class="text-decoration-none">Forgot Password?</a>
                                </div>
                                
                                <button type="submit" class="btn btn-login w-100">
                                    <i class="bi-box-arrow-in-right me-2"></i>Sign In
                                </button>
                            </form>
                            
                            <div class="divider">
                                <span>OR</span>
                            </div>
                            
                            <div class="social-login">
                                <button class="social-btn">
                                    <i class="bi-google"></i> Google
                                </button>
                                <button class="social-btn">
                                    <i class="bi-facebook"></i> Facebook
                                </button>
                            </div>
                            
                            <p class="text-center mt-4 mb-0">
                                Don't have an account? <a href="contact.php" class="text-decoration-none fw-bold">Sign Up</a>
                            </p>
                            
                            <p class="text-center mt-3">
                                <a href="index.html" class="text-decoration-none"><i class="bi-arrow-left me-2"></i>Back to Home</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
    </body>
</html>