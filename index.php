<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Care Hub - Your Wellness Journey</title>
    <link rel="stylesheet" href="assets/css/modern.css">
</head>
<body>
    <nav>
        <div class="container">
            <div class="nav-content">
                <div class="logo">💙 Self-Care Hub</div>
                <div class="nav-links">
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn btn-primary">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <h1>🌟 Your Self-Care Journey Starts Here</h1>
            <p>Track daily habits, monitor your mood, practice gratitude, and build better wellness routines - all in one beautiful app</p>
            <a href="register.php" class="btn btn-primary" style="font-size: 18px; padding: 16px 32px;">🚀 Get Started Free</a>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2>✨ Powerful Features</h2>
            <div class="grid">
                <div class="feature-card">
                    <div style="font-size: 48px; margin-bottom: 16px;">📝</div>
                    <h3>Daily Habit Tracking</h3>
                    <p>Track 5 essential habits: sleep, hydration, exercise, meditation, and journaling. Build consistency and watch your streak grow!</p>
                </div>
                <div class="feature-card">
                    <div style="font-size: 48px; margin-bottom: 16px;">😊</div>
                    <h3>Mood Monitoring</h3>
                    <p>Log your daily emotions with notes. Track patterns and gain insights into your mental wellbeing over time.</p>
                </div>
                <div class="feature-card">
                    <div style="font-size: 48px; margin-bottom: 16px;">🙏</div>
                    <h3>Gratitude Journal</h3>
                    <p>Practice daily gratitude with guided prompts. Reflect on the positive aspects of your life and boost happiness.</p>
                </div>
                <div class="feature-card">
                    <div style="font-size: 48px; margin-bottom: 16px;">🧘</div>
                    <h3>Breathing Exercises</h3>
                    <p>Guided breathing techniques including Box, 4-7-8, and Calm breathing to reduce stress and anxiety.</p>
                </div>
                <div class="feature-card">
                    <div style="font-size: 48px; margin-bottom: 16px;">📊</div>
                    <h3>Progress Analytics</h3>
                    <p>View your streak, completion rates, and statistics. Stay motivated with visual progress tracking.</p>
                </div>
                <div class="feature-card">
                    <div style="font-size: 48px; margin-bottom: 16px;">🤖</div>
                    <h3>AI Suggestions</h3>
                    <p>Get personalized wellness tips based on your habits and mood patterns. Smart recommendations just for you.</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>💙 Made with love for your wellness journey</p>
        <p>&copy; 2024 Self-Care Hub - All Rights Reserved</p>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>
