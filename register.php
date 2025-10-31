<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif (!validateEmail($email)) {
        $error = 'Invalid email format';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Email already registered';
        } else {
            // Create user
            $hashed_password = hashPassword($password);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $success = 'Registration successful! Redirecting to login...';
                header("refresh:2;url=login.php");
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Self-Care Hub</title>
    <link rel="stylesheet" href="assets/css/modern.css">
</head>
<body>
    <div class="auth-container">
        <div class="card">
            <h1>💙 Self-Care Hub</h1>
            <h2>Create Your Account</h2>

            <?php if ($error): ?>
                <div class="alert alert-error">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <label for="name">👤 Full Name</label>
                <input type="text" id="name" name="name" placeholder="John Doe" required>

                <label for="email">✉️ Email Address</label>
                <input type="email" id="email" name="email" placeholder="your@email.com" required>

                <label for="password">🔒 Password</label>
                <input type="password" id="password" name="password" placeholder="At least 6 characters" required>

                <label for="confirm_password">🔐 Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">🚀 Create Account</button>
            </form>

            <p style="text-align: center; margin-top: 24px; color: #64748b;">
                Already have an account? <a href="login.php" style="color: var(--primary); font-weight: 600;">Login</a>
            </p>
        </div>
    </div>
    
    <script src="assets/js/app.js"></script>
</body>
</html>
