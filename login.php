<?php
// Fix path issues - use absolute path from project root
$config_path = dirname(dirname(__FILE__)) . '/includes/config.php';
if (!file_exists($config_path)) {
    die("Config file not found at: " . $config_path);
}

include $config_path;

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('admin/index.php');
}

$errors = [];

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $errors[] = "Please enter both username and password";
    } else {
        // Check user credentials
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = TRUE");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['login_time'] = time();

            // Redirect to admin dashboard
            redirect('admin/index.php');
        } else {
            $errors[] = "Invalid username or password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Kenyan E-Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0c1a2c 0%, #1a365d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            padding: 3rem;
            width: 100%;
            max-width: 400px;
            border: 1px solid #475569;
        }

        .logo {
            text-align: center;
            margin-bottom: 2rem;
            color: #3b82f6;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .logo::before {
            content: "🇰🇪";
            margin-right: 0.5rem;
        }

        h2 {
            text-align: center;
            color: #f1f5f9;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #cbd5e1;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            background: #1e293b;
            border: 2px solid #475569;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            color: #f1f5f9;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn {
            display: block;
            width: 100%;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            font-size: 1rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            margin-bottom: 1rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #475569;
            color: #cbd5e1;
            box-shadow: none;
        }

        .btn-outline:hover {
            background: #475569;
            color: #f1f5f9;
            border-color: #475569;
        }

        .btn-home {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-home:hover {
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.5);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border-color: #ef4444;
        }

        .register-link {
            text-align: center;
            margin-top: 2rem;
            color: #94a3b8;
        }

        .register-link a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .forgot-password {
            text-align: center;
            margin-top: 1rem;
        }

        .forgot-password a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .forgot-password a:hover {
            text-decoration: underline;
            color: #3b82f6;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">Kenyan E-Store</div>
        <h2>Admin Login</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" name="username" id="username" class="form-control" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <div class="button-group">
                <button type="submit" name="login" class="btn">🔐 Login</button>
                <a href="<?php echo url('index.php'); ?>" class="btn btn-home">🏠 Back to Home</a>
            </div>
        </form>

        <div class="forgot-password">
            <a href="<?php echo url('admin/forgot-password.php'); ?>">Forgot your password?</a>
        </div>

        <div class="register-link">
            Don't have an account? <a href="<?php echo url('admin/register.php'); ?>">Register here</a>
        </div>
    </div>
</body>
</html>