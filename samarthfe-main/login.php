<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'login';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');
    
    if (empty($email) || empty($password)) {
        $error = 'Email and password are required';
    } else {
        $conn = getDBConnection();
        
        if ($action === 'register') {
            // Registration
            if (empty($name)) {
                $error = 'Name is required for registration';
            } else {
                // Check if email already exists
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $error = 'Email already registered';
                } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Sanitize name and email
            $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $email = filter_var($email, FILTER_SANITIZE_EMAIL);
            
            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashedPassword);
                    
                    if ($stmt->execute()) {
                        $success = 'Account created successfully! You can now login.';
                    } else {
                        $error = 'Registration failed. Please try again.';
                    }
                }
                $stmt->close();
            }
        } else {
            // Login
            // Sanitize email
            $email = filter_var($email, FILTER_SANITIZE_EMAIL);
            
            $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    header('Location: index.php');
                    exit;
                } else {
                    $error = 'Invalid email or password';
                }
            } else {
                $error = 'Invalid email or password';
            }
            $stmt->close();
        }
        
        $conn->close();
    }
}

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | FabElec</title>
    <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
    <div style="display: flex; min-height: 100vh;">
        <!-- Left Side - Image -->
        <div style="display: none; position: relative; width: 50%;" class="login-image">
            <img src="bgimage1.jpg" 
                 alt="Fabrication work" 
                 style="width: 100%; height: 100%; object-fit: cover;" />
            <div style="position: absolute; inset: 0; background: linear-gradient(to right, hsl(var(--background) / 0.8), transparent);"></div>
            <div style="position: absolute; bottom: 3rem; left: 3rem; max-width: 28rem;">
                <h2 style="font-size: 1.875rem; font-weight: 700;">Welcome to FabElec</h2>
                <p style="margin-top: 1rem; color: hsl(var(--muted-foreground));">
                    Your trusted partner for quality fabrication and electrical services. Join us to manage your projects efficiently.
                </p>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div style="display: flex; flex-direction: column; justify-content: center; width: 100%; padding: 2rem;" class="login-form">
            <a href="index.php" style="display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem; font-size: 0.875rem; color: hsl(var(--muted-foreground)); transition: color 0.3s;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back to Home
            </a>

            <div style="max-width: 28rem; margin: 0 auto; width: 100%;">
                <!-- Logo -->
                <div style="display: flex; align-items: center; margin-bottom: 2rem;">
                    <img src="public/images/logo.png" alt="FabElec Logo" style="height: 6.5rem; width: auto; max-width: 600px; object-fit: contain; display: block;" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=\'font-size: 1.25rem; font-weight: 700;\'>FabElec</span>';" />
                </div>

                <h1 style="font-size: 1.5rem; font-weight: 700;" id="formTitle">Welcome back</h1>
                <p style="margin-top: 0.5rem; color: hsl(var(--muted-foreground));" id="formSubtitle">
                    Enter your credentials to access your account
                </p>

                <?php if ($error): ?>
                    <div style="margin-top: 1rem; padding: 0.75rem; border-radius: 0.5rem; background-color: hsl(var(--destructive) / 0.1); border: 1px solid hsl(var(--destructive)); color: hsl(var(--destructive));">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div style="margin-top: 1rem; padding: 0.75rem; border-radius: 0.5rem; background-color: hsl(var(--primary) / 0.1); border: 1px solid hsl(var(--primary)); color: hsl(var(--primary));">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" style="margin-top: 2rem;" id="authForm">
                    <input type="hidden" name="action" id="formAction" value="login" />
                    
                    <div id="nameField" style="display: none; margin-bottom: 1.25rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; font-weight: 500;">Full Name</label>
                        <input type="text" name="name" placeholder="John Doe" required 
                               style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid hsl(var(--input)); background-color: hsl(var(--background)); color: hsl(var(--foreground)); font-family: inherit; font-size: 1rem;" />
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; font-weight: 500;">Email</label>
                        <div style="position: relative;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                 style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: hsl(var(--muted-foreground));">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <input type="email" name="email" placeholder="you@example.com" required 
                                   style="width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.5rem; border-radius: 0.5rem; border: 1px solid hsl(var(--input)); background-color: hsl(var(--background)); color: hsl(var(--foreground)); font-family: inherit; font-size: 1rem;" />
                        </div>
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; font-weight: 500;">Password</label>
                        <div style="position: relative;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                 style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: hsl(var(--muted-foreground));">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <input type="password" name="password" id="passwordInput" placeholder="••••••••" required 
                                   style="width: 100%; padding: 0.75rem 2.5rem 0.75rem 2.5rem; border-radius: 0.5rem; border: 1px solid hsl(var(--input)); background-color: hsl(var(--background)); color: hsl(var(--foreground)); font-family: inherit; font-size: 1rem;" />
                            <button type="button" id="togglePassword" 
                                    style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: hsl(var(--muted-foreground)); cursor: pointer; padding: 0.25rem;">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg id="eyeOffIcon" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div id="forgotPassword" style="display: flex; align-items: center; justify-content: flex-end; margin-bottom: 1.25rem;">
                        <button type="button" style="font-size: 0.875rem; color: hsl(var(--primary)); background: none; border: none; cursor: pointer;">
                            Forgot password?
                        </button>
                    </div>

                    <button type="submit" style="width: 100%; padding: 0.75rem; border-radius: 9999px; background-color: hsl(var(--primary)); color: hsl(var(--primary-foreground)); font-size: 1rem; font-weight: 500; border: none; cursor: pointer; transition: opacity 0.3s;" 
                            onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'" id="submitButton">
                        Sign In
                    </button>
                </form>

                <div style="margin-top: 1.5rem; text-align: center; font-size: 0.875rem; color: hsl(var(--muted-foreground));">
                    <span id="toggleText">Don't have an account? </span>
                    <button type="button" id="toggleForm" style="font-weight: 500; color: hsl(var(--primary)); background: none; border: none; cursor: pointer;">
                        Sign up
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle between login and register
        const toggleForm = document.getElementById('toggleForm');
        const formAction = document.getElementById('formAction');
        const nameField = document.getElementById('nameField');
        const formTitle = document.getElementById('formTitle');
        const formSubtitle = document.getElementById('formSubtitle');
        const submitButton = document.getElementById('submitButton');
        const toggleText = document.getElementById('toggleText');
        const forgotPassword = document.getElementById('forgotPassword');
        let isLogin = true;

        toggleForm.addEventListener('click', () => {
            isLogin = !isLogin;
            
            if (isLogin) {
                formAction.value = 'login';
                nameField.style.display = 'none';
                nameField.querySelector('input').removeAttribute('required');
                formTitle.textContent = 'Welcome back';
                formSubtitle.textContent = 'Enter your credentials to access your account';
                submitButton.textContent = 'Sign In';
                toggleText.textContent = "Don't have an account? ";
                toggleForm.textContent = 'Sign up';
                forgotPassword.style.display = 'flex';
            } else {
                formAction.value = 'register';
                nameField.style.display = 'block';
                nameField.querySelector('input').setAttribute('required', 'required');
                formTitle.textContent = 'Create an account';
                formSubtitle.textContent = 'Fill in your details to get started';
                submitButton.textContent = 'Create Account';
                toggleText.textContent = 'Already have an account? ';
                toggleForm.textContent = 'Sign in';
                forgotPassword.style.display = 'none';
            }
        });

        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');

        togglePassword.addEventListener('click', () => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.style.display = 'none';
                eyeOffIcon.style.display = 'block';
            } else {
                passwordInput.type = 'password';
                eyeIcon.style.display = 'block';
                eyeOffIcon.style.display = 'none';
            }
        });

        // Show login image on larger screens
        if (window.innerWidth >= 1024) {
            document.querySelector('.login-image').style.display = 'block';
            document.querySelector('.login-form').style.width = '50%';
        }

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                document.querySelector('.login-image').style.display = 'block';
                document.querySelector('.login-form').style.width = '50%';
            } else {
                document.querySelector('.login-image').style.display = 'none';
                document.querySelector('.login-form').style.width = '100%';
            }
        });
    </script>
    <script src="assets/js/main.js"></script>
</body>
</html>

