<?php
include 'includes/config.php';
include 'includes/functions.php';

// Simple protection - you can change this password
$secret_password = 'stara2025'; // Change this to whatever you want

// Check if password is provided
if (!isset($_POST['password'])) {
    // Show password form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Store Management Access</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { 
                font-family: 'Segoe UI', sans-serif; 
                background: linear-gradient(135deg, #0c1a2c 0%, #1a365d 100%);
                color: white; 
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .login-container {
                background: rgba(30, 41, 59, 0.9);
                padding: 3rem;
                border-radius: 15px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.3);
                border: 1px solid #475569;
                text-align: center;
                max-width: 400px;
                width: 90%;
            }
            .logo {
                font-size: 2rem;
                font-weight: 700;
                margin-bottom: 1rem;
                color: #F5F5DC;
            }
            .form-group {
                margin-bottom: 1.5rem;
                text-align: left;
            }
            label {
                display: block;
                margin-bottom: 0.5rem;
                color: #94a3b8;
            }
            input[type="password"] {
                width: 100%;
                padding: 1rem;
                border: 1px solid #475569;
                border-radius: 8px;
                background: #0f172a;
                color: white;
                font-size: 1rem;
            }
            .btn {
                background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
                color: white;
                padding: 1rem 2rem;
                border: none;
                border-radius: 8px;
                font-size: 1rem;
                font-weight: 600;
                cursor: pointer;
                width: 100%;
                transition: all 0.3s ease;
            }
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            }
            .error {
                color: #ef4444;
                margin-top: 1rem;
                background: rgba(239, 68, 68, 0.1);
                padding: 0.75rem;
                border-radius: 6px;
                border: 1px solid #ef4444;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="logo">🔐 Store Management</div>
            <p style="color: #cbd5e1; margin-bottom: 2rem;">Enter management password to continue</p>
            
            <form method="POST">
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" required 
                           placeholder="Enter management password">
                </div>
                <button type="submit" class="btn">Access Admin Panel</button>
            </form>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="error">❌ Incorrect password. Please try again.</div>
            <?php endif; ?>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Check password
if ($_POST['password'] === $secret_password) {
    // Password correct - redirect to admin login
    header('Location: ' . url('admin/login.php'));
    exit;
} else {
    // Password incorrect - redirect back with error
    header('Location: manage-store.php?error=1');
    exit;
}
?>
