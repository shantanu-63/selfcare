<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$success = '';
$error = '';

// Handle mood submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mood = sanitize($_POST['mood']);
    $note = sanitize($_POST['note'] ?? '');
    $today = date('Y-m-d');
    
    if (empty($mood)) {
        $error = 'Please select a mood';
    } else {
        // Check if mood already exists for today
        $stmt = $conn->prepare("SELECT id FROM mood_tracker WHERE user_id = ? AND date = ?");
        $stmt->bind_param("is", $user_id, $today);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing mood
            $stmt = $conn->prepare("UPDATE mood_tracker SET mood = ?, note = ? WHERE user_id = ? AND date = ?");
            $stmt->bind_param("ssis", $mood, $note, $user_id, $today);
        } else {
            // Insert new mood
            $stmt = $conn->prepare("INSERT INTO mood_tracker (user_id, mood, note, date) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $user_id, $mood, $note, $today);
        }
        
        if ($stmt->execute()) {
            $success = 'Mood tracked successfully!';
        } else {
            $error = 'Failed to track mood';
        }
    }
}

// Get today's mood
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT mood, note FROM mood_tracker WHERE user_id = ? AND date = ?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$result = $stmt->get_result();
$today_mood = $result->fetch_assoc();

// Get mood history for the last 7 days
$stmt = $conn->prepare("SELECT mood, date FROM mood_tracker WHERE user_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) ORDER BY date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$mood_history = [];
while ($row = $result->fetch_assoc()) {
    $mood_history[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mood Tracker - Self-Care Hub</title>
    <link rel="stylesheet" href="assets/css/modern.css">
    <style>
        .mood-selector { display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 15px; margin: 20px 0; }
        .mood-btn { padding: 20px; border: 2px solid #ddd; border-radius: 10px; background: white; cursor: pointer; text-align: center; transition: all 0.3s; }
        .mood-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .mood-btn.selected { border-color: #007bff; background: #e7f3ff; }
        .mood-emoji { font-size: 32px; margin-bottom: 5px; }
        .history-item { padding: 15px; border-left: 3px solid #007bff; margin-bottom: 10px; background: #f8f9fa; border-radius: 5px; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="logo">💙 Self-Care Hub</div>
        <nav>
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="mood-tracker-simple.php" class="active">😊 Mood Tracker</a>
            <a href="gratitude-simple.php">🙏 Gratitude</a>
            <a href="breathing-simple.php">🧘 Breathing</a>
            <a href="profile.php">👤 Profile</a>
            <a href="logout.php">🚪 Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <h1>🌈 Mood Tracker</h1>
        <p>How are you feeling today?</p>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>How are you feeling today?</h2>
            
            <form method="POST" action="">
                <div class="mood-selector">
                    <button type="button" class="mood-btn <?php echo ($today_mood && $today_mood['mood'] === 'amazing') ? 'selected' : ''; ?>" onclick="selectMood('amazing', this)">
                        <div class="mood-emoji">😄</div>
                        <div>Amazing</div>
                    </button>
                    
                    <button type="button" class="mood-btn <?php echo ($today_mood && $today_mood['mood'] === 'good') ? 'selected' : ''; ?>" onclick="selectMood('good', this)">
                        <div class="mood-emoji">😊</div>
                        <div>Good</div>
                    </button>
                    
                    <button type="button" class="mood-btn <?php echo ($today_mood && $today_mood['mood'] === 'okay') ? 'selected' : ''; ?>" onclick="selectMood('okay', this)">
                        <div class="mood-emoji">😐</div>
                        <div>Okay</div>
                    </button>
                    
                    <button type="button" class="mood-btn <?php echo ($today_mood && $today_mood['mood'] === 'sad') ? 'selected' : ''; ?>" onclick="selectMood('sad', this)">
                        <div class="mood-emoji">😢</div>
                        <div>Sad</div>
                    </button>
                    
                    <button type="button" class="mood-btn <?php echo ($today_mood && $today_mood['mood'] === 'stressed') ? 'selected' : ''; ?>" onclick="selectMood('stressed', this)">
                        <div class="mood-emoji">😰</div>
                        <div>Stressed</div>
                    </button>
                </div>

                <input type="hidden" name="mood" id="selected-mood" value="<?php echo $today_mood['mood'] ?? ''; ?>" required>

                <label for="note">Add a note (optional)</label>
                <textarea name="note" id="note" rows="3" placeholder="What's on your mind?"><?php echo htmlspecialchars($today_mood['note'] ?? ''); ?></textarea>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Save Mood</button>
            </form>
        </div>

        <?php if (!empty($mood_history)): ?>
        <div class="card" style="margin-top: 20px;">
            <h2>Recent Moods</h2>
            <?php foreach ($mood_history as $entry): ?>
                <div class="history-item">
                    <strong><?php echo formatDate($entry['date']); ?></strong>: 
                    <?php echo ucfirst($entry['mood']); ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </main>

    <script src="assets/js/app.js"></script>
    <script>
        function selectMood(mood, button) {
            // Remove selected class from all buttons
            document.querySelectorAll('.mood-btn').forEach(btn => {
                btn.classList.remove('selected');
            });
            
            // Add selected class to clicked button
            button.classList.add('selected');
            
            // Set hidden input value
            document.getElementById('selected-mood').value = mood;
        }
    </script>
</body>
</html>
