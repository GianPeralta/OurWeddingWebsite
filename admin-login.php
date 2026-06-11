<?php
/**
 * Admin Login Page
 * Secure authentication for wedding admin dashboard
 */

require_once 'includes/config.php';

// Admin credentials (change these to your own secure credentials)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', password_hash('wedding2026', PASSWORD_DEFAULT)); // Change 'wedding2026' to your password

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Debug: Log login attempt
    error_log("Login attempt - Username: $username");
    
    if ($username === ADMIN_USERNAME && password_verify($password, ADMIN_PASSWORD)) {
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['admin_login_time'] = time();
        
        // Debug: Log successful login
        error_log("Login successful - Session ID: " . session_id());
        
        header('Location: admin-dashboard.php');
        exit;
    } else {
        error_log("Login failed - Invalid credentials");
        $error = 'Invalid username or password';
    }
}

// Check if already logged in
if (isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true) {
    error_log("Already authenticated - Redirecting to dashboard");
    header('Location: admin-dashboard.php');
    exit;
}

$page_title = 'Admin Login';
$page_description = 'Secure login for wedding administration';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_TITLE; ?></title>
    <link rel="icon" type="image/png" href="circular-logo.png">
    <link rel="stylesheet" href="styles/main.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #FFF5F3 0%, #F5E8E4 100%);
        }
        
        .login-container {
            background: white;
            padding: 3rem 2.5rem;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(23, 22, 4, 0.15);
            max-width: 420px;
            width: 90%;
            border: 2px solid #9C947D;
        }
        
        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-logo img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 8px 20px rgba(23, 22, 4, 0.1);
        }
        
        .login-title {
            font-family: var(--font-primary);
            font-size: 2.5rem;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 0.5rem;
            letter-spacing: 0.05em;
        }
        
        .login-subtitle {
            font-family: var(--font-accent);
            font-size: 1rem;
            color: var(--secondary-color);
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            font-family: var(--font-secondary);
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .form-group input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e8e8e8;
            border-radius: 8px;
            font-family: var(--font-secondary);
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(120, 109, 64, 0.1);
        }
        
        .error-message {
            background: #ffe6e6;
            color: #c70000;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #c70000;
            font-size: 0.95rem;
        }
        
        .login-btn {
            width: 100%;
            padding: 1.1rem;
            background: linear-gradient(135deg, #3F3B16 0%, #786D40 100%);
            color: #FFF5F3;
            border: none;
            border-radius: 50px;
            font-family: var(--font-secondary);
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(63, 59, 22, 0.25);
        }
        
        .login-btn:hover {
            background: linear-gradient(135deg, #786D40 0%, #9C947D 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(63, 59, 22, 0.35);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: var(--secondary-color);
            text-decoration: none;
            font-family: var(--font-accent);
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }
        
        .back-link:hover {
            color: var(--primary-color);
        }
        
        /* Responsive Design for Mobile and Tablet */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .login-container {
                padding: 2rem 1.5rem;
                width: 95%;
            }
            
            .login-title {
                font-size: 2rem;
            }
            
            .login-subtitle {
                font-size: 1rem;
            }
            
            .form-group label {
                font-size: 1rem;
            }
            
            .form-group input {
                padding: 1rem;
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 1.5rem 1rem;
            }
            
            .login-logo img {
                width: 80px;
                height: 80px;
            }
            
            .login-title {
                font-size: 1.75rem;
            }
            
            .login-subtitle {
                font-size: 1rem;
            }
            
            .form-group {
                margin-bottom: 1.25rem;
            }
            
            .form-group label {
                font-size: 1rem;
            }
            
            .form-group input {
                font-size: 1.1rem;
            }
            
            .login-btn {
                padding: 1rem;
                font-size: 1.05rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-logo">
            <img src="logo.png" alt="<?php echo SITE_TITLE; ?> logo">
        </div>
        
        <h1 class="login-title">Admin Access</h1>
        <p class="login-subtitle">Wedding Dashboard Login</p>
        
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    required 
                    autocomplete="username"
                    autofocus
                >
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    autocomplete="current-password"
                >
            </div>
            
            <button type="submit" class="login-btn">Login</button>
        </form>
        
        <a href="index.php" class="back-link">← Back to Website</a>
    </div>
</body>
</html>
