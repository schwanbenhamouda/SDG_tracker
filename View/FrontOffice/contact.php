
<!doctype html>
<html lang="en">
<?php
session_start(); // Add session start at the very beginning

// ✅ FIXED PATHS - Go up 2 levels instead of 3
require_once __DIR__ . '/../../controller/UserController.php';
require_once __DIR__ . '/../../model/user.php';

// Create controller instance
$userController = new UserController();

// Initialize response variables
$response = '';
$responseType = '';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Create a new User object with form values
        $user = new User(
            null, // id (auto-increment)
            $_POST['username'], // username
            $_POST['email'], // email
            password_hash($_POST['password'], PASSWORD_DEFAULT), // password hash
            $_POST['role'] ?? 'individual', // role from form
            $_POST['avatar_url'] ?? null, // avatar_url (optional)
            $_POST['country'] ?? null, // country
            $_POST['age_group'] ?? null // age_group
        );

        // Add user to database
        $userId = $userController->addUser($user);
        
        $response = "User registered successfully! Your ID is: " . $userId;
        $responseType = 'success';
        
    } catch (Exception $e) {
        $response = "Registration failed: " . $e->getMessage();
        $responseType = 'danger';
    }
}
?>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>User Registration - Topic Listing</title>

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
                        
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link href="css/templatemo-topic-listing.css" rel="stylesheet">

        <style>
            .form-section {
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                margin-bottom: 20px;
            }
            .form-section h4 {
                color: #13547a;
                margin-bottom: 20px;
                padding-bottom: 10px;
                border-bottom: 2px solid #80d0c7;
            }
            .form-control:focus {
                border-color: #80d0c7;
                box-shadow: 0 0 0 0.25rem rgba(128, 208, 199, 0.25);
            }
            .avatar-option {
                width: 100%;
                aspect-ratio: 1;
                border-radius: 50%;
                background: #f8f9fa;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 3px solid #e9ecef;
                cursor: pointer;
                transition: all 0.3s;
                overflow: hidden;
            }
            .avatar-option:hover {
                border-color: #80d0c7;
                transform: scale(1.05);
            }
            .avatar-option.selected {
                border-color: #13547a;
                box-shadow: 0 0 0 3px rgba(19, 84, 122, 0.2);
            }
            .avatar-option img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .role-card {
                border: 2px solid #e9ecef;
                border-radius: 10px;
                padding: 20px;
                text-align: center;
                cursor: pointer;
                transition: all 0.3s;
                margin-bottom: 15px;
            }
            .role-card:hover {
                border-color: #80d0c7;
                background: #f8f9fa;
            }
            .role-card.selected {
                border-color: #13547a;
                background: #e3f2fd;
            }
            .role-card i {
                font-size: 36px;
                color: #13547a;
                margin-bottom: 10px;
            }
            .password-strength {
                height: 5px;
                border-radius: 3px;
                margin-top: 5px;
                transition: all 0.3s;
            }
            .alert {
                margin-bottom: 20px;
            }
        </style>
    </head>
    
    <body class="topics-listing-page" id="top">

        <main>

            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="index.php">
                        <i class="bi-back"></i>
                        <span>Topic</span>
                    </a>

                    <div class="d-lg-none ms-auto me-4">
                        <a href="login.php" class="navbar-icon bi-person smoothscroll"></a>
                    </div>
    
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
    
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-lg-5 me-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="index.php#section_1">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="index.php#section_2">Browse Topics</a>
                            </li>
    
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="index.php#section_3">How it works</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="index.php#section_4">FAQs</a>
                            </li>
    
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="index.php#section_5">Contact</a>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#section_5" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pages</a>

                                <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                                    <li><a class="dropdown-item" href="topics-listing.html">Topics Listing</a></li>

                                    <li><a class="dropdown-item active" href="contact.php">Register</a></li>
                                </ul>
                            </li>
                        </ul>

                        <div class="d-none d-lg-block">
                            <a href="login.php" class="navbar-icon bi-person smoothscroll"></a>
                        </div>
                    </div>
                </div>
            </nav>


            <header class="site-header d-flex flex-column justify-content-center align-items-center">
                <div class="container">
                    <div class="row align-items-center">

                        <div class="col-lg-5 col-12">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Homepage</a></li>

                                    <li class="breadcrumb-item active" aria-current="page">Registration</li>
                                </ol>
                            </nav>

                            <h2 class="text-white">Join Our Community</h2>
                        </div>

                    </div>
                </div>
            </header>


            <section class="section-padding section-bg">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-12 col-12 mb-4">
                            <h3 class="mb-2">Create Your Account</h3>
                            <p class="text-muted">Fill in the information below to get started</p>
                        </div>

                        <div class="col-lg-8 col-12 mx-auto">
                            
                            <?php if ($response): ?>
                                <div class="alert alert-<?php echo $responseType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                                    <?php echo htmlspecialchars($response); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form id="registrationForm" method="POST" action="contact.php" class="custom-form" role="form">
                                
                                <!-- Account Information Section -->
                                <div class="form-section">
                                    <h4><i class="bi-person-circle me-2"></i>Account Information</h4>
                                    <div class="row">
                                        <div class="col-lg-6 col-12 mb-3">
                                            <div class="form-floating">
                                                <input type="text" name="username" id="username" class="form-control" placeholder="Username" required>
                                                <label for="username">Username *</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-12 mb-3">
                                            <div class="form-floating">
                                                <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" class="form-control" placeholder="Email" required>
                                                <label for="email">Email Address *</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-12 mb-3">
                                            <div class="form-floating">
                                                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required minlength="8">
                                                <label for="password">Password *</label>
                                            </div>
                                            <div class="password-strength" id="passwordStrength"></div>
                                            <small class="text-muted">Minimum 8 characters</small>
                                        </div>

                                        <div class="col-lg-6 col-12 mb-3">
                                            <div class="form-floating">
                                                <input type="password" name="confirm_password" id="confirmPassword" class="form-control" placeholder="Confirm Password" required>
                                                <label for="confirmPassword">Confirm Password *</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Profile Information Section -->
                                <div class="form-section">
                                    <h4><i class="bi-person-badge me-2"></i>Profile Information</h4>
                                    <div class="row">
                                        <div class="col-lg-12 col-12 mb-3">
                                            <label class="form-label">Choose Your Avatar (Optional)</label>
                                            <input type="hidden" name="avatar_url" id="avatarUrl">
                                            <div class="row" id="avatarGallery">
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Felix">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Felix" alt="Avatar 1">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Aneka">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Aneka" alt="Avatar 2">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Midnight">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Midnight" alt="Avatar 3">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Lucy">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lucy" alt="Avatar 4">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Max">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Max" alt="Avatar 5">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Sophie">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Sophie" alt="Avatar 6">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Oliver">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Oliver" alt="Avatar 7">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Emma">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Emma" alt="Avatar 8">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Charlie">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Charlie" alt="Avatar 9">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Mia">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Mia" alt="Avatar 10">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Leo">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Leo" alt="Avatar 11">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-4 mb-3">
                                                    <div class="avatar-option" data-avatar="https://api.dicebear.com/7.x/avataaars/svg?seed=Bella">
                                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Bella" alt="Avatar 12">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-12">
                                            <div class="mb-3">
                                                <div class="form-floating">
                                                    <select name="country" id="country" class="form-control">
                                                        <option value="">Select Country</option>
                                                        <option value="USA">United States</option>
                                                        <option value="UK">United Kingdom</option>
                                                        <option value="Canada">Canada</option>
                                                        <option value="Australia">Australia</option>
                                                        <option value="Germany">Germany</option>
                                                        <option value="France">France</option>
                                                        <option value="Tunisia">Tunisia</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                    <label for="country">Country</label>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <div class="form-floating">
                                                    <select name="age_group" id="ageGroup" class="form-control">
                                                        <option value="">Select Age Group</option>
                                                        <option value="under_18">Under 18</option>
                                                        <option value="18_25">18-25</option>
                                                        <option value="26_35">26-35</option>
                                                        <option value="36_50">36-50</option>
                                                        <option value="over_50">Over 50</option>
                                                    </select>
                                                    <label for="ageGroup">Age Group</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Account Type Section -->
                                <div class="form-section">
                                    <h4><i class="bi-briefcase me-2"></i>Account Type *</h4>
                                    <input type="hidden" name="role" id="roleInput" value="individual" required>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-12">
                                            <div class="role-card selected" data-role="individual">
                                                <i class="bi-person"></i>
                                                <h5>Individual</h5>
                                                <p class="small mb-0">Personal account for individual users</p>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-4 col-12">
                                            <div class="role-card" data-role="business">
                                                <i class="bi-building"></i>
                                                <h5>Business</h5>
                                                <p class="small mb-0">For companies and organizations</p>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-4 col-12">
                                            <div class="role-card" data-role="community">
                                                <i class="bi-people"></i>
                                                <h5>Community</h5>
                                                <p class="small mb-0">For groups and communities</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Terms and Submit -->
                                <div class="form-section">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="terms" required>
                                        <label class="form-check-label" for="terms">
                                            I agree to the <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a> *
                                        </label>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6 col-12 mb-2">
                                            <button type="submit" class="form-control btn btn-primary">Create Account</button>
                                        </div>
                                        <div class="col-lg-6 col-12">
                                            <button type="reset" class="form-control btn btn-outline-secondary">Clear Form</button>
                                        </div>
                                    </div>

                                    <p class="text-center mt-3 mb-0">
                                        Already have an account? <a href="login.php">Sign In</a>
                                    </p>
                                </div>

                            </form>
                        </div>

                        <!-- Info Sidebar -->
                        <div class="col-lg-4 col-12 mt-5 mt-lg-0">
                            <div class="form-section">
                                <h5><i class="bi-gift me-2"></i>Member Benefits</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi-check-circle text-success me-2"></i>Earn points for activities</li>
                                    <li class="mb-2"><i class="bi-check-circle text-success me-2"></i>Level up from Bronze to Gold</li>
                                    <li class="mb-2"><i class="bi-check-circle text-success me-2"></i>Access exclusive content</li>
                                    <li class="mb-2"><i class="bi-check-circle text-success me-2"></i>Connect with community</li>
                                    <li class="mb-2"><i class="bi-check-circle text-success me-2"></i>Special rewards and badges</li>
                                </ul>
                            </div>

                            <div class="form-section">
                                <h5><i class="bi-shield-check me-2"></i>Your Data is Safe</h5>
                                <p class="small mb-0">We use industry-standard encryption to protect your personal information and will never share it with third parties.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>

        <footer class="site-footer section-padding">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-12 mb-4 pb-2">
                        <a class="navbar-brand mb-2" href="index.php">
                            <i class="bi-back"></i>
                            <span>Topic</span>
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <h6 class="site-footer-title mb-3">Resources</h6>

                        <ul class="site-footer-links">
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Home</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">How it works</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">FAQs</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Contact</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                        <h6 class="site-footer-title mb-3">Information</h6>

                        <p class="text-white d-flex mb-1">
                            <a href="tel: 305-240-9671" class="site-footer-link">
                                305-240-9671
                            </a>
                        </p>

                        <p class="text-white d-flex">
                            <a href="mailto:info@company.com" class="site-footer-link">
                                info@company.com
                            </a>
                        </p>
                    </div>

                    <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            English</button>

                            <ul class="dropdown-menu">
                                <li><button class="dropdown-item" type="button">Thai</button></li>

                                <li><button class="dropdown-item" type="button">Myanmar</button></li>

                                <li><button class="dropdown-item" type="button">Arabic</button></li>
                            </ul>
                        </div>

                        <p class="copyright-text mt-lg-5 mt-4">Copyright © 2048 Topic Listing Center. All rights reserved.
                        <br><br>Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a></p>
                        
                    </div>

                </div>
            </div>
        </footer>

        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/custom.js"></script>

        <script>
            // Avatar selection
            const avatarOptions = document.querySelectorAll('.avatar-option');
            const avatarUrlInput = document.getElementById('avatarUrl');

            avatarOptions.forEach(option => {
                option.addEventListener('click', function() {
                    avatarOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    avatarUrlInput.value = this.getAttribute('data-avatar');
                });
            });

            // Role selection
            const roleCards = document.querySelectorAll('.role-card');
            const roleInput = document.getElementById('roleInput');

            roleCards.forEach(card => {
                card.addEventListener('click', function() {
                    roleCards.forEach(c => c.classList.remove('selected'));
                    this.classList.add('selected');
                    roleInput.value = this.getAttribute('data-role');
                });
            });

            // Password strength indicator
            const passwordInput = document.getElementById('password');
            const strengthBar = document.getElementById('passwordStrength');

            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;

                if (password.length >= 8) strength++;
                if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                if (password.match(/[0-9]/)) strength++;
                if (password.match(/[^a-zA-Z0-9]/)) strength++;

                const colors = ['#dc3545', '#ffc107', '#28a745', '#0d6efd'];
                const widths = ['25%', '50%', '75%', '100%'];

                if (password.length > 0) {
                    strengthBar.style.width = widths[strength - 1] || '25%';
                    strengthBar.style.backgroundColor = colors[strength - 1] || '#dc3545';
                } else {
                    strengthBar.style.width = '0';
                }
            });

            // Form validation
            const form = document.getElementById('registrationForm');
            form.addEventListener('submit', function(e) {
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('confirmPassword').value;

                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return false;
                }

                if (!roleInput.value) {
                    e.preventDefault();
                    alert('Please select an account type!');
                    return false;
                }

                // Form will submit naturally to PHP
            });
        </script>

    </body>
</html>