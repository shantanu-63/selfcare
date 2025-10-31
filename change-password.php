<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'All fields are required';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match';
    } else {
        // Verify current password
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if (!verifyPassword($current_password, $user['password'])) {
            $error = 'Current password is incorrect';
        } else {
            // Update password
            $hashed_password = hashPassword($new_password);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashed_password, $user_id);
            
            if ($stmt->execute()) {
                $success = 'Password changed successfully!';
            } else {
                $error = 'Failed to change password';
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
    <title>Change Password - Self-Care Hub</title>
    <link rel="stylesheet" href="assets/css/modern.css">
</head>
<body>
    <div class="auth-container">
        <div class="card">
            <h1>💙 Self-Care Hub</h1>
            <h2>Change Password</h2>

            <?php if ($error): ?>
                <div class="alert alert-error">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <label for="current_password">🔒 Current Password</label>
                <input type="password" id="current_password" name="current_password" placeholder="Enter current password" required>

                <label for="new_password">🔑 New Password</label>
                <input type="password" id="new_password" name="new_password" placeholder="At least 6 characters" required>

                <label for="confirm_password">🔐 Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" required>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Change Password</button>
            </form>

            <p style="text-align: center; margin-top: 24px; color: #64748b;">
                <a href="profile.php" style="color: var(--primary); font-weight: 600;">← Back to Profile</a>
            </p>
        </div>
    </div>
    
    <script src="assets/js/app.js"></script>
</body>
</html>
