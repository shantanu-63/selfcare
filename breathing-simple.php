<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Breathing Exercise - Self-Care Hub</title>
    <link rel="stylesheet" href="assets/css/modern.css">
    <style>
        .techniques { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin: 20px 0; }
        .technique-card { padding: 20px; border: 2px solid #ddd; border-radius: 10px; background: white; cursor: pointer; text-align: center; transition: all 0.3s; }
        .technique-card:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-color: #007bff; }
        .technique-card.active { border-color: #007bff; background: #e7f3ff; }
        .breathing-circle { width: 250px; height: 250px; margin: 30px auto; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; transition: transform 4s ease-in-out; box-shadow: 0 0 40px rgba(102, 126, 234, 0.4); }
        .breathing-circle.inhale { transform: scale(1.4); }
        .breathing-circle.exhale { transform: scale(0.9); }
        .breath-text { font-size: 28px; font-weight: bold; color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        .controls { display: flex; gap: 10px; justify-content: center; margin: 20px 0; }
        .stats { display: flex; gap: 40px; justify-content: center; margin: 20px 0; padding: 20px; background: #f8f9fa; border-radius: 10px; }
        .stat { text-align: center; }
        .stat-value { font-size: 32px; font-weight: bold; color: #007bff; }
        .stat-label { color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="logo">💙 Self-Care Hub</div>
        <nav>
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="mood-tracker-simple.php">😊 Mood Tracker</a>
            <a href="gratitude-simple.php">🙏 Gratitude</a>
            <a href="breathing-simple.php" class="active">🧘 Breathing</a>
            <a href="profile.php">👤 Profile</a>
            <a href="logout.php">🚪 Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <h1>🧘 Breathing Exercise</h1>
        <p>Find your calm with guided breathing techniques</p>

        <div class="card">
            <h2>Choose a Technique</h2>
            <div class="techniques">
                <div class="technique-card" onclick="selectTechnique('Box Breathing', 4, 4, 4, 4, this)">
                    <h3>📦 Box Breathing</h3>
                    <p>Inhale 4s • Hold 4s<br>Exhale 4s • Hold 4s</p>
                    <small>Great for stress and focus</small>
                </div>

                <div class="technique-card" onclick="selectTechnique('4-7-8 Breathing', 4, 7, 8, 0, this)">
                    <h3>🌙 4-7-8 Breathing</h3>
                    <p>Inhale 4s • Hold 7s<br>Exhale 8s</p>
                    <small>Perfect for sleep</small>
                </div>

                <div class="technique-card" onclick="selectTechnique('Calm Breathing', 5, 0, 5, 0, this)">
                    <h3>🧘 Calm Breathing</h3>
                    <p>Inhale 5s<br>Exhale 5s</p>
                    <small>Simple and relaxing</small>
                </div>
            </div>
        </div>

        <div class="card" style="text-align: center;">
            <div class="breathing-circle" id="breathingCircle">
                <div class="breath-text" id="breathText">Select a technique</div>
            </div>
            
            <div class="controls">
                <button class="btn btn-primary" id="startBtn" onclick="startBreathing()" disabled>▶ Start</button>
                <button class="btn" id="stopBtn" onclick="stopBreathing()" disabled>⏸ Pause</button>
                <button class="btn" onclick="resetBreathing()">🔄 Reset</button>
            </div>

            <div class="stats" id="stats" style="display: none;">
                <div class="stat">
                    <div class="stat-value" id="cycleCount">0</div>
                    <div class="stat-label">Cycles</div>
                </div>
                <div class="stat">
                    <div class="stat-value" id="timeElapsed">0:00</div>
                    <div class="stat-label">Time</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Benefits</h2>
            <div class="grid">
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 40px;">🧠</div>
                    <h4>Reduces Stress</h4>
                    <p>Activates relaxation response</p>
                </div>
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 40px;">😴</div>
                    <h4>Better Sleep</h4>
                    <p>Calms the nervous system</p>
                </div>
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 40px;">🎯</div>
                    <h4>Improves Focus</h4>
                    <p>Increases oxygen to brain</p>
                </div>
            </div>
        </div>
    </main>

    <script src="assets/js/app.js"></script>
    <script>
        let breathConfig = null;
        let isBreathing = false;
        let cycles = 0;
        let startTime = null;
        let timerInterval = null;

        function selectTechnique(name, inhale, hold1, exhale, hold2, element) {
            // Remove active class from all cards
            document.querySelectorAll('.technique-card').forEach(card => {
                card.classList.remove('active');
            });
            
            // Add active class to selected card
            element.classList.add('active');
            
            breathConfig = { name, inhale, hold1, exhale, hold2 };
            document.getElementById('startBtn').disabled = false;
            document.getElementById('breathText').textContent = 'Ready to begin';
            resetBreathing();
        }

        function startBreathing() {
            if (!breathConfig) return;
            
            isBreathing = true;
            document.getElementById('startBtn').disabled = true;
            document.getElementById('stopBtn').disabled = false;
            document.getElementById('stats').style.display = 'flex';
            
            if (startTime === null) {
                startTime = Date.now();
                timerInterval = setInterval(updateTimer, 1000);
            } else {
                timerInterval = setInterval(updateTimer, 1000);
            }
            
            breatheCycle();
        }

        function breatheCycle() {
            if (!isBreathing) return;
            
            const { inhale, hold1, exhale, hold2 } = breathConfig;
            const circle = document.getElementById('breathingCircle');
            const text = document.getElementById('breathText');
            
            // Inhale
            text.textContent = 'Inhale';
            circle.className = 'breathing-circle inhale';
            
            setTimeout(() => {
                if (!isBreathing) return;
                
                // Hold 1
                if (hold1 > 0) {
                    text.textContent = 'Hold';
                    circle.className = 'breathing-circle';
                }
                
                setTimeout(() => {
                    if (!isBreathing) return;
                    
                    // Exhale
                    text.textContent = 'Exhale';
                    circle.className = 'breathing-circle exhale';
                    
                    setTimeout(() => {
                        if (!isBreathing) return;
                        
                        // Hold 2
                        if (hold2 > 0) {
                            text.textContent = 'Hold';
                            circle.className = 'breathing-circle';
                        }
                        
                        setTimeout(() => {
                            if (!isBreathing) return;
                            cycles++;
                            document.getElementById('cycleCount').textContent = cycles;
                            breatheCycle();
                        }, hold2 * 1000);
                        
                    }, exhale * 1000);
                    
                }, hold1 * 1000);
                
            }, inhale * 1000);
        }

        function stopBreathing() {
            isBreathing = false;
            document.getElementById('startBtn').disabled = false;
            document.getElementById('stopBtn').disabled = true;
            document.getElementById('breathText').textContent = 'Paused';
            clearInterval(timerInterval);
        }

        function resetBreathing() {
            isBreathing = false;
            cycles = 0;
            startTime = null;
            clearInterval(timerInterval);
            
            document.getElementById('cycleCount').textContent = '0';
            document.getElementById('timeElapsed').textContent = '0:00';
            document.getElementById('breathText').textContent = breathConfig ? 'Ready to begin' : 'Select a technique';
            document.getElementById('breathingCircle').className = 'breathing-circle';
            document.getElementById('startBtn').disabled = !breathConfig;
            document.getElementById('stopBtn').disabled = true;
            document.getElementById('stats').style.display = 'none';
        }

        function updateTimer() {
            if (startTime === null) return;
            
            const elapsed = Math.floor((Date.now() - startTime) / 1000);
            const minutes = Math.floor(elapsed / 60);
            const seconds = elapsed % 60;
            document.getElementById('timeElapsed').textContent = 
                `${minutes}:${seconds.toString().padStart(2, '0')}`;
        }
    </script>
</body>
</html>
