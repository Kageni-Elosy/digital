<?php
session_start();
include("config.php");

// Redirect if already logged in
if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

// Handle Login
if(isset($_POST['login'])){
    try {
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        
        if (empty($username) || empty($password)) {
            $error = "Username and password are required!";
        } else {
            $stmt = $conn->prepare("SELECT id, username, email, password, full_name, role FROM users 
            WHERE (username = :username OR email = :username) AND password = :password");
            $stmt->execute([':username' => $username, ':password' => $password]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($user){
                $_SESSION['user'] = $user['username'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['full_name'];
                
                // Update last login
                $update_stmt = $conn->prepare("UPDATE users SET last_login=NOW() WHERE id = :id");
                $update_stmt->execute([':id' => $user['id']]);
                
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid username/email or password!";
            }
        }
    } catch (PDOException $e) {
        $error = "Login error: " . $e->getMessage();
    }
}

// Handle Signup
if(isset($_POST['signup'])){
    try {
        $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';
        
        // Validation
        if(empty($fullname) || empty($username) || empty($email) || empty($phone) || empty($password)){
            $error = "All fields are required!";
        } elseif($password !== $confirm_password){
            $error = "Passwords do not match!";
        } elseif(strlen($password) < 4){
            $error = "Password must be at least 4 characters!";
        } elseif(!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)){
            $error = "Please enter a valid email address!";
        } elseif(!preg_match('/^(07|01)[0-9]{8}$/', $phone)){
            $error = "Please enter a valid Kenyan phone number (07XXXXXXXX or 01XXXXXXXX)!";
        } else {
            // Check if username exists
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
            $check_stmt->execute([':username' => $username]);
            if($check_stmt->rowCount() > 0){
                $error = "Username already exists!";
            } else {
                // Check if email exists
                $check_email_stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
                $check_email_stmt->execute([':email' => $email]);
                if($check_email_stmt->rowCount() > 0){
                    $error = "Email already registered!";
                } else {
                    // Insert new user using PDO
                    $insert_stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone_number, role, created_at) 
                                                  VALUES (:username, :email, :password, :fullname, :phone, 'user', NOW())");
                    $result = $insert_stmt->execute([
                        ':username' => $username,
                        ':email' => $email,
                        ':password' => $password,
                        ':fullname' => $fullname,
                        ':phone' => $phone
                    ]);
                    
                    if($result){
                        $success = "Account created successfully! You can now login.";
                    } else {
                        $error = "Registration failed. Please try again.";
                    }
                }
            }
        }
    } catch (PDOException $e) {
        $error = "Signup error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Digital Maize System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Auth Container */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2d5016 0%, #667eea 50%, #764ba2 100%);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        /* Animated maize background elements */
        .auth-wrapper::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 400"><g fill="rgba(255,215,0,0.08)"><path d="M100,0 Q120,50 115,100 Q110,150 100,200 Q90,150 85,100 Q80,50 100,0" stroke="rgba(255,215,0,0.1)" stroke-width="2"/><circle cx="95" cy="80" r="6"/><circle cx="100" cy="120" r="6"/><circle cx="105" cy="160" r="6"/></g></svg>');
            background-size: contain;
            background-repeat: no-repeat;
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
            opacity: 0.3;
        }
        
        .auth-wrapper::after {
            content: '';
            position: absolute;
            bottom: -10%;
            left: -5%;
            width: 350px;
            height: 350px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 400"><g fill="rgba(255,215,0,0.08)"><path d="M100,0 Q120,50 115,100 Q110,150 100,200 Q90,150 85,100 Q80,50 100,0" stroke="rgba(255,215,0,0.1)" stroke-width="2"/><circle cx="95" cy="80" r="6"/><circle cx="100" cy="120" r="6"/><circle cx="105" cy="160" r="6"/></g></svg>');
            background-size: contain;
            background-repeat: no-repeat;
            animation: float 20s ease-in-out infinite reverse;
            pointer-events: none;
            opacity: 0.3;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(-15deg); }
            50% { transform: translateY(20px) rotate(-10deg); }
        }
        
        .auth-wrapper-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
            max-width: 1200px;
            width: 100%;
            position: relative;
            z-index: 1;
        }
        
        .maize-showcase {
            display: flex;
            flex-direction: column;
            gap: 20px;
            color: white;
            position: relative;
            z-index: 2;
        }
        
        .maize-showcase h2 {
            font-size: 3.5em;
            font-weight: bold;
            margin: 0;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .maize-image-large {
            font-size: 5em;
            animation: bounce 2s ease-in-out infinite;
            filter: drop-shadow(0 5px 10px rgba(0,0,0,0.3));
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .maize-showcase p {
            font-size: 1.3em;
            opacity: 0.95;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            line-height: 1.8;
            font-weight: 500;
        }
        
        .maize-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        
        .maize-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            padding: 25px;
            color: white;
            text-align: center;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .maize-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .maize-card:hover::before {
            left: 100%;
        }
        
        .maize-card:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        .maize-card-icon {
            font-size: 3.5em;
            margin-bottom: 12px;
            display: block;
            animation: float 3s ease-in-out infinite;
            filter: drop-shadow(0 3px 8px rgba(0,0,0,0.2));
        }
        
        .maize-card h3 {
            margin: 0 0 8px 0;
            font-size: 1.2em;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .maize-card p {
            margin: 0;
            font-size: 0.95em;
            opacity: 0.95;
            font-weight: 500;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .auth-container {
            display: flex;
            justify-content: center;
            width: 100%;
        }
        
        .auth-card {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 25px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.4);
            overflow: hidden;
            animation: slideUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 3px solid rgba(102, 126, 234, 0.2);
        }
        
        .auth-header {
            background: linear-gradient(135deg, #2d5016 0%, #667eea 50%, #764ba2 100%);
            padding: 50px 30px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .auth-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,215,0,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .auth-header h1 {
            color: white;
            font-size: 2.8em;
            margin-bottom: 8px;
            border-bottom: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }
        
        .auth-header h1 span {
            display: inline-block;
            animation: bounce 2s ease-in-out infinite;
            font-size: 1.1em;
        }
        
        .auth-header p {
            opacity: 0.95;
            font-size: 1.15em;
            position: relative;
            z-index: 1;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        
        .auth-tabs {
            display: flex;
            background: linear-gradient(90deg, #f8f9fa 0%, #ffffff 100%);
            border-bottom: 2px solid #e0e0e0;
        }
        
        .auth-tab {
            flex: 1;
            padding: 18px;
            text-align: center;
            cursor: pointer;
            font-weight: 700;
            color: #999;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: none;
            background: none;
            font-size: 1em;
            position: relative;
            letter-spacing: 0.5px;
        }
        
        .auth-tab:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }
        
        .auth-tab.active {
            color: #667eea;
            background: white;
        }
        
        .auth-tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            animation: slideIn 0.4s ease;
        }
        
        @keyframes slideIn {
            from { width: 0; left: 50%; }
            to { width: 100%; left: 0; }
        }
        
        .auth-body {
            padding: 30px;
        }
        
        .auth-form {
            display: none;
            animation: slideIn 0.5s ease;
        }
        
        .auth-form.active {
            display: block;
        }
        
        .demo-credentials {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border: 1px dashed #667eea;
        }
        
        .demo-credentials h4 {
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .cred-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: white;
            border-radius: 8px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #e0e0e0;
        }
        
        .cred-item:hover {
            transform: translateX(5px);
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
        }
        
        .cred-item span {
            background: #667eea;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8em;
            font-weight: 600;
        }
        
        .cred-item code {
            color: #333;
            font-size: 0.9em;
        }
        
        .password-strength {
            height: 5px;
            margin-top: 8px;
            border-radius: 3px;
            background: #e0e0e0;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s ease;
        }
        
        .strength-weak { background: #f5576c; width: 33.33%; }
        .strength-medium { background: #f093fb; width: 66.66%; }
        .strength-strong { background: #667eea; width: 100%; }
        
        .password-hint {
            font-size: 0.8em;
            margin-top: 5px;
            color: #666;
        }
        
        .terms {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
            font-size: 0.9em;
            color: #666;
        }
        
        .terms input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .terms a {
            color: #667eea;
            text-decoration: none;
        }
        
        .terms a:hover {
            text-decoration: underline;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
            margin-bottom: 0;
        }
        
        .alert {
            margin: 20px 30px;
        }
        
        @media (max-width: 768px) {
            .auth-wrapper-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .maize-showcase {
                display: none;
            }
            
            .auth-card {
                max-width: 90%;
            }
        }
        
        @media (max-width: 480px) {
            .auth-header {
                padding: 35px 20px;
            }
            
            .auth-header h1 {
                font-size: 1.8em;
            }
            
            .auth-header p {
                font-size: 1em;
            }
            
            .auth-body {
                padding: 20px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 15px;
            }
            
            .auth-wrapper-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .maize-showcase {
                display: none;
            }
            
            .maize-showcase h2 {
                font-size: 2em;
            }
            
            .maize-showcase p {
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-wrapper-content">
            <!-- Left Side: Maize Information & Showcase -->
            <div class="maize-showcase">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div class="maize-image-large">🌽</div>
                    <h2 style="margin: 0;">Digital Maize</h2>
                </div>
                <p>✓ Efficient record keeping for maize farmers<br>✓ Track deliveries and manage farmer data<br>✓ Generate detailed analytics and reports</p>
                
                <div class="maize-grid">
                    <div class="maize-card">
                        <span class="maize-card-icon">📊</span>
                        <h3>Track Deliveries</h3>
                        <p>Record and monitor all maize deliveries</p>
                    </div>
                    
                    <div class="maize-card">
                        <span class="maize-card-icon">👨‍🌾</span>
                        <h3>Manage Farmers</h3>
                        <p>Keep farmer information organized</p>
                    </div>
                    
                    <div class="maize-card">
                        <span class="maize-card-icon">📈</span>
                        <h3>View Reports</h3>
                        <p>Generate detailed analytics</p>
                    </div>
                    
                    <div class="maize-card">
                        <span class="maize-card-icon">🔐</span>
                        <h3>Secure Access</h3>
                        <p>Protected user accounts</p>
                    </div>
                </div>
            </div>
            
            <!-- Right Side: Auth Card -->
            <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1><span>🌽</span> Digital Maize</h1>
                <p>Record Keeping System</p>
            </div>
            
            <!-- Auth Tabs -->
            <div class="auth-tabs">
                <button class="auth-tab active" onclick="showAuthForm('login')" id="login-tab">🔐 LOGIN</button>
                <button class="auth-tab" onclick="showAuthForm('signup')" id="signup-tab">📝 SIGN UP</button>
            </div>
            
            <!-- Error/Success Messages -->
            <?php if($error): ?>
                <div class="alert alert-error">
                    <span>❌</span>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success">
                    <span>✅</span>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <div class="auth-body">
                <!-- LOGIN FORM -->
                <div id="login-form" class="auth-form active">
                    <form method="POST" class="styled-form">
                        <div class="form-group">
                            <label>Username or Email</label>
                            <input 
                                type="text" 
                                name="username" 
                                placeholder="Enter your username or email" 
                                required
                                autofocus
                            >
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                placeholder="Enter your password" 
                                required
                            >
                            <div class="forgot-password">
                                <a href="#" onclick="alert('Please contact the administrator to reset your password.')">Forgot password?</a>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">
                                🔐 Login to System
                            </button>
                        </div>
                    </form>
                    
                    <!-- Demo Credentials -->
                    <div class="demo-credentials">
                        <h4>📋 Demo Accounts</h4>
                        <div class="cred-item" onclick="fillLogin('admin', 'admin123')">
                            <span>ADMIN</span>
                            <code>Username: admin | Password: admin123</code>
                        </div>
                        <div class="cred-item" onclick="fillLogin('user', 'user123')">
                            <span>USER</span>
                            <code>Username: user | Password: user123</code>
                        </div>
                        <div class="cred-item" onclick="fillLogin('manager', 'manager123')">
                            <span>MANAGER</span>
                            <code>Username: manager | Password: manager123</code>
                        </div>
                        <p style="font-size: 0.8em; margin-top: 10px; color: #999; text-align: center;">
                            👆 Click on any demo account to auto-fill
                        </p>
                    </div>
                </div>
                
                <!-- SIGNUP FORM -->
                <div id="signup-form" class="auth-form">
                    <form method="POST" class="styled-form" onsubmit="return validateSignup()">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input 
                                type="text" 
                                name="fullname" 
                                placeholder="Enter your full name" 
                                required
                            >
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Username</label>
                                <input 
                                    type="text" 
                                    name="username" 
                                    placeholder="Choose username" 
                                    required
                                >
                            </div>
                            
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input 
                                    type="text" 
                                    name="phone" 
                                    placeholder="07XXXXXXXX" 
                                    required
                                >
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Email Address</label>
                            <input 
                                type="email" 
                                name="email" 
                                placeholder="Enter your email" 
                                required
                            >
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Password</label>
                                <input 
                                    type="password" 
                                    id="signup-password"
                                    name="password" 
                                    placeholder="Create password" 
                                    onkeyup="checkPasswordStrength()"
                                    required
                                >
                                <div class="password-strength">
                                    <div id="password-strength-bar" class="password-strength-bar"></div>
                                </div>
                                <div class="password-hint" id="password-hint">
                                    Use at least 4 characters
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input 
                                    type="password" 
                                    id="signup-confirm"
                                    name="confirm_password" 
                                    placeholder="Confirm password" 
                                    onkeyup="checkPasswordMatch()"
                                    required
                                >
                                <div class="password-hint" id="password-match-hint"></div>
                            </div>
                        </div>
                        
                        <div class="terms">
                            <input type="checkbox" id="terms" required>
                            <label for="terms">
                                I agree to the <a href="#" onclick="alert('Terms of Service - This is a demo application')">Terms of Service</a> and 
                                <a href="#" onclick="alert('Privacy Policy - This is a demo application')">Privacy Policy</a>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="signup" class="btn btn-primary" style="width: 100%;">
                                ✅ Create Free Account
                            </button>
                        </div>
                    </form>
                    
                    <p style="text-align: center; margin-top: 20px; color: #666;">
                        Already have an account? 
                        <a href="#" onclick="showAuthForm('login'); return false;" style="color: #667eea; font-weight: 600;">
                            Login here
                        </a>
                    </p>
                </div>
            </div>
        </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle between Login and Signup forms
        function showAuthForm(form) {
            // Update tabs
            document.getElementById('login-tab').classList.remove('active');
            document.getElementById('signup-tab').classList.remove('active');
            
            // Hide both forms
            document.getElementById('login-form').classList.remove('active');
            document.getElementById('signup-form').classList.remove('active');
            
            if(form === 'login') {
                document.getElementById('login-tab').classList.add('active');
                document.getElementById('login-form').classList.add('active');
            } else {
                document.getElementById('signup-tab').classList.add('active');
                document.getElementById('signup-form').classList.add('active');
            }
        }
        
        // Fill login form with demo credentials
        function fillLogin(username, password) {
            const loginForm = document.getElementById('login-form');
            const usernameInput = loginForm.querySelector('input[name="username"]');
            const passwordInput = loginForm.querySelector('input[name="password"]');
            
            usernameInput.value = username;
            passwordInput.value = password;
            
            // Highlight effect
            usernameInput.style.borderColor = '#28a745';
            passwordInput.style.borderColor = '#28a745';
            
            setTimeout(() => {
                usernameInput.style.borderColor = '';
                passwordInput.style.borderColor = '';
            }, 2000);
            
            // Switch to login tab
            showAuthForm('login');
        }
        
        // Password strength checker
        function checkPasswordStrength() {
            const password = document.getElementById('signup-password').value;
            const strengthBar = document.getElementById('password-strength-bar');
            const hint = document.getElementById('password-hint');
            
            strengthBar.className = 'password-strength-bar';
            
            if(password.length < 4) {
                strengthBar.classList.add('strength-weak');
                hint.innerHTML = 'Weak - Too short';
                hint.style.color = '#f5576c';
            } else if(password.length < 6) {
                strengthBar.classList.add('strength-medium');
                hint.innerHTML = 'Medium - Good enough';
                hint.style.color = '#f093fb';
            } else {
                strengthBar.classList.add('strength-strong');
                hint.innerHTML = 'Strong - Excellent';
                hint.style.color = '#667eea';
            }
            
            checkPasswordMatch();
        }
        
        // Check if passwords match
        function checkPasswordMatch() {
            const password = document.getElementById('signup-password').value;
            const confirm = document.getElementById('signup-confirm').value;
            const hint = document.getElementById('password-match-hint');
            
            if(confirm.length > 0) {
                if(password === confirm) {
                    hint.innerHTML = '✅ Passwords match';
                    hint.style.color = '#28a745';
                } else {
                    hint.innerHTML = '❌ Passwords do not match';
                    hint.style.color = '#dc3545';
                }
            } else {
                hint.innerHTML = '';
            }
        }
        
        // Form validation
        function validateSignup() {
            const password = document.getElementById('signup-password').value;
            const confirm = document.getElementById('signup-confirm').value;
            const phone = document.querySelector('input[name="phone"]').value;
            const terms = document.getElementById('terms').checked;
            
            // Phone validation (Kenyan numbers)
            const phoneRegex = /^(07|01)[0-9]{8}$/;
            if(!phoneRegex.test(phone)) {
                alert('Please enter a valid Kenyan phone number (07XXXXXXXX or 01XXXXXXXX)');
                return false;
            }
            
            if(password !== confirm) {
                alert('Passwords do not match!');
                return false;
            }
            
            if(password.length < 4) {
                alert('Password must be at least 4 characters long!');
                return false;
            }
            
            if(!terms) {
                alert('Please agree to the Terms & Conditions');
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>