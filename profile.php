<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    
    if (empty($name) || empty($email)) {
        $error = 'Name and email are required';
    } elseif (!validateEmail($email)) {
        $error = 'Invalid email format';
    } else {
        // Check if email is taken by another user
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Email is already taken';
        } else {
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $name, $email, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $success = 'Profile updated successfully!';
            } else {
                $error = 'Failed to update profile';
            }
        }
    }
}

// Get user data
$user = getUserData($user_id, $conn);

// Get statistics
$stmt = $conn->prepare("SELECT COUNT(DISTINCT date) as total_days FROM habits WHERE user_id = ? AND status = 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$stats = $result->fetch_assoc();

$stmt = $conn->prepare("SELECT COUNT(*) as mood_entries FROM mood_tracker WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$mood_stats = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Self-Care Hub</title>
    <link rel="stylesheet" href="assets/css/modern.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">💙 Self-Care Hub</div>
        <nav>
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="mood-tracker-simple.php">😊 Mood Tracker</a>
            <a href="gratitude-simple.php">🙏 Gratitude</a>
            <a href="breathing-simple.php">🧘 Breathing</a>
            <a href="profile.php" class="active">👤 Profile</a>
            <a href="logout.php">🚪 Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <h1>👤 Your Profile</h1>
        <p>Manage your account and track your wellness journey</p>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="grid" style="margin-top: 20px;">
            <div class="card">
                <h2>Edit Profile</h2>
                
                <form method="POST" action="">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Update Profile</button>
                </form>
            </div>

            <div class="card">
                <h2>Your Statistics</h2>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <h3><?php echo $user['streak']; ?>🔥</h3>
                    <p>Day Streak</p>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <h3><?php echo $stats['total_days']; ?>⭐</h3>
                    <p>Active Days</p>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
                    <h3><?php echo $mood_stats['mood_entries']; ?>😊</h3>
                    <p>Mood Entries</p>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #ec4899, #db2777);">
                    <h3>🎉</h3>
                    <p><?php echo formatDate($user['join_date']); ?></p>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top: 20px;">
            <h2>Account Actions</h2>
            
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 15px;">
                <a href="change-password.php" class="btn" style="text-decoration: none;">🔑 Change Password</a>
                <a href="logout.php" class="btn" style="text-decoration: none; background: #dc3545; color: white;">🚪 Logout</a>
            </div>
        </div>
    </main>

    <script src="assets/js/app.js"></script>
</body>
</html>
