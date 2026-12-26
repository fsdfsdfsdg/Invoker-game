<?php
require_once 'config.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Игра — Invoker Speed</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="bg-orbs">
        <div class="orb quas"></div>
        <div class="orb wex"></div>
        <div class="orb exort"></div>
    </div>

    <header>
        <div class="logo"><a href="index.php">INVOKER <span>SPEED</span></a></div>
        <nav>
            <span class="user-name"><?= htmlspecialchars($user['username']) ?></span>
            <a href="leaderboard.php" class="btn">Рейтинг</a>
            <a href="logout.php" class="btn btn-ghost">Выйти</a>
        </nav>
    </header>

    <main class="game-container">
        <div class="game-hud">
            <div class="hud-item">
                <span class="label">Время</span>
                <span id="timer" class="value">60</span>
            </div>
            <div class="hud-item">
                <span class="label">Очки</span>
                <span id="score" class="value">0</span>
            </div>
            <div class="hud-item">
                <span class="label">Правильно</span>
                <span id="correct" class="value">0</span>
            </div>
        </div>

        <div id="current-skill" class="current-skill">
            <div class="skill-name" id="skill-name">Нажми «Старт»</div>
            <div class="skill-combo" id="skill-combo">—</div>
        </div>

        <div class="input-area">
            <input type="text" id="skill-input" placeholder="Введи комбо (Q W E)..." 
                   autocomplete="off" spellcheck="false" disabled maxlength="3">
            <div class="hint">Q = Quas · W = Wex · E = Exort · Enter или пробел = подтвердить</div>
        </div>

        <div class="game-controls">
            <button id="start-btn" class="btn btn-large btn-primary">Старт</button>
            <button id="restart-btn" class="btn btn-large" style="display:none">Ещё раз</button>
        </div>

        <div id="result-panel" class="result-panel" style="display:none">
            <h2>Время вышло!</h2>
            <p>Твой результат: <strong id="final-score">0</strong> очков</p>
            <p>Правильных скиллов: <strong id="final-correct">0</strong></p>
            <div id="save-status"></div>
            <a href="leaderboard.php" class="btn btn-primary">Смотреть рейтинг</a>
        </div>

        <div class="skills-list">
            <h3>Все комбо</h3>
            <div class="skills-grid" id="skills-grid"></div>
        </div>
    </main>

    <script src="js/game.js"></script>
</body>
</html>