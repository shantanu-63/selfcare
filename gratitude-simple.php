<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$success = '';
$error = '';

// Handle gratitude entry
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entry = sanitize($_POST['entry']);
    $today = date('Y-m-d');
    
    if (empty($entry)) {
        $error = 'Please write something you\'re grateful for';
    } else {
        // Check if entry exists for today
        $stmt = $conn->prepare("SELECT id FROM gratitude_journal WHERE user_id = ? AND date = ?");
        $stmt->bind_param("is", $user_id, $today);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing entry
            $stmt = $conn->prepare("UPDATE gratitude_journal SET entry = ? WHERE user_id = ? AND date = ?");
            $stmt->bind_param("sis", $entry, $user_id, $today);
        } else {
            // Insert new entry
            $stmt = $conn->prepare("INSERT INTO gratitude_journal (user_id, entry, date) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $entry, $today);
        }
        
        if ($stmt->execute()) {
            $success = 'Gratitude entry saved!';
        } else {
            $error = 'Failed to save entry';
        }
    }
}

// Get all gratitude entries
$stmt = $conn->prepare("SELECT entry, date FROM gratitude_journal WHERE user_id = ? ORDER BY date DESC LIMIT 10");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$entries = [];
while ($row = $result->fetch_assoc()) {
    $entries[] = $row;
}

// Get today's entry
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT entry FROM gratitude_journal WHERE user_id = ? AND date = ?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$result = $stmt->get_result();
$today_entry = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gratitude Journal - Self-Care Hub</title>
    <link rel="stylesheet" href="assets/css/modern.css">
    <style>
        .prompts { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; margin: 20px 0; }
        .prompt-btn { padding: 15px; border: 2px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; transition: all 0.3s; }
        .prompt-btn:hover { background: #f0f7ff; border-color: #007bff; transform: translateY(-2px); }
        .entry-item { padding: 15px; border-left: 3px solid #28a745; margin-bottom: 10px; background: #f8f9fa; border-radius: 5px; }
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
            <a href="mood-tracker-simple.php">😊 Mood Tracker</a>
            <a href="gratitude-simple.php" class="active">🙏 Gratitude</a>
            <a href="breathing-simple.php">🧘 Breathing</a>
            <a href="profile.php">👤 Profile</a>
            <a href="logout.php">🚪 Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <h1>🙏 Gratitude Journal</h1>
        <p>Count your blessings, one day at a time</p>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>Today's Gratitude</h2>
            
            <form method="POST" action="">
                <label for="entry">I am grateful for...</label>
                <textarea name="entry" id="entry" rows="5" 
                          placeholder="Take a moment to reflect on what you're thankful for today. It could be big or small - every blessing counts."
                          required><?php echo htmlspecialchars($today_entry['entry'] ?? ''); ?></textarea>
                <small style="color: #666; display: block; margin: 10px 0;">💡 Tip: Try to be specific and feel the emotion as you write</small>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Save Gratitude Entry</button>
            </form>
        </div>

        <div class="card" style="margin-top: 20px;">
            <h2>Need Inspiration?</h2>
            
            <div class="prompts">
                <button class="prompt-btn" onclick="setPrompt('A person who made me smile today')">
                    👥 Someone who made you smile
                </button>
                <button class="prompt-btn" onclick="setPrompt('A small moment of joy I experienced')">
                    ❤️ A moment of joy
                </button>
                <button class="prompt-btn" onclick="setPrompt('Something beautiful I noticed')">
                    👁️ Something beautiful
                </button>
                <button class="prompt-btn" onclick="setPrompt('A challenge that helped me grow')">
                    🌱 A lesson learned
                </button>
                <button class="prompt-btn" onclick="setPrompt('A comfort or privilege I have')">
                    🏠 A comfort you have
                </button>
                <button class="prompt-btn" onclick="setPrompt('Something about my body or health')">
                    💓 Your health
                </button>
            </div>
        </div>

        <?php if (!empty($entries)): ?>
        <div class="card" style="margin-top: 20px;">
            <h2>Your Gratitude Journey</h2>
            <?php foreach ($entries as $entry): ?>
                <div class="entry-item">
                    <div style="color: #666; font-size: 14px; margin-bottom: 5px;">
                        📅 <?php echo formatDate($entry['date']); ?>
                    </div>
                    <div style="font-style: italic;">
                        "<?php echo htmlspecialchars($entry['entry']); ?>"
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </main>

    <script src="assets/js/app.js"></script>
    <script>
        function setPrompt(text) {
            document.getElementById('entry').value = text + ': ';
            document.getElementById('entry').focus();
            // Move cursor to end
            const elem = document.getElementById('entry');
            elem.setSelectionRange(elem.value.length, elem.value.length);
        }
    </script>
</body>
</html>
