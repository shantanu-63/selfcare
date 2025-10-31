<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Handle habit toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_habit') {
    $habit = sanitize($_POST['habit']);
    $status = (int)$_POST['status'];
    $today = date('Y-m-d');
    
    // Check if habit exists for today
    $stmt = $conn->prepare("SELECT id FROM habits WHERE user_id = ? AND habit_name = ? AND date = ?");
    $stmt->bind_param("iss", $user_id, $habit, $today);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update existing habit
        $stmt = $conn->prepare("UPDATE habits SET status = ? WHERE user_id = ? AND habit_name = ? AND date = ?");
        $stmt->bind_param("iiss", $status, $user_id, $habit, $today);
        $stmt->execute();
    } else {
        // Insert new habit
        $stmt = $conn->prepare("INSERT INTO habits (user_id, habit_name, status, date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $user_id, $habit, $status, $today);
        $stmt->execute();
    }
    
    // Redirect to refresh the page
    header('Location: dashboard.php');
    exit();
}

// Update streak
$streak = calculateStreak($user_id, $conn);
$stmt = $conn->prepare("UPDATE users SET streak = ? WHERE id = ?");
$stmt->bind_param("ii", $streak, $user_id);
$stmt->execute();

// Get today's habits
$today_habits = getTodayHabits($user_id, $conn);
$completion = getCompletionPercentage($user_id, $conn);

// Get AI suggestion
$ai_suggestion = getAISuggestion($user_id, $conn);

// Get today's mood
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT mood FROM mood_tracker WHERE user_id = ? AND date = ?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$result = $stmt->get_result();
$today_mood = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Self-Care Hub</title>
    <link rel="stylesheet" href="assets/css/modern.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">💙 Self-Care Hub</div>
        <nav>
            <a href="dashboard.php" class="active">📊 Dashboard</a>
            <a href="mood-tracker-simple.php">😊 Mood Tracker</a>
            <a href="gratitude-simple.php">🙏 Gratitude</a>
            <a href="breathing-simple.php">🧘 Breathing</a>
            <a href="profile.php">👤 Profile</a>
            <a href="logout.php">🚪 Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <h1>Welcome, <?php echo htmlspecialchars($user_name); ?></h1>
        <p><?php echo date('F j, Y'); ?></p>

        <div class="grid" style="margin-top: 30px;">
            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <h3><?php echo $streak; ?>🔥</h3>
                <p>Day Streak</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                <h3><?php echo $completion; ?>%</h3>
                <p>Today's Progress</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
                <h3><?php echo $today_mood ? ucfirst($today_mood['mood']) : '😐'; ?></h3>
                <p>Current Mood</p>
            </div>
        </div>

        <div class="card">
            <h2>📝 Daily Habits</h2>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo $completion; ?>%"><?php echo $completion; ?>%</div>
            </div>

            <?php
            $habits = ['Sleep' => '😴', 'Water' => '💧', 'Exercise' => '🏃', 'Meditation' => '🧘', 'Journaling' => '📔'];
            foreach ($habits as $habit => $emoji):
                $is_completed = isset($today_habits[$habit]) && $today_habits[$habit] == 1;
            ?>
                <div class="habit-item">
                    <input type="checkbox" 
                           id="habit-<?php echo $habit; ?>" 
                           <?php echo $is_completed ? 'checked' : ''; ?>
                           onchange="toggleHabit('<?php echo $habit; ?>', this.checked)">
                    <label for="habit-<?php echo $habit; ?>"><?php echo $emoji . ' ' . $habit; ?></label>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <h2>💡 AI Suggestion</h2>
            <div class="alert alert-info">
                <span>🤖</span>
                <span><?php echo $ai_suggestion; ?></span>
            </div>
        </div>
    </main>

    <script src="assets/js/app.js"></script>
</body>
</html>
