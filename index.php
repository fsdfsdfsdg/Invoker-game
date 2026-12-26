<?php
require_once 'config.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoker Speed — Тренировка комбо</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="bg-orbs">
        <div class="orb quas"></div>
        <div class="orb wex"></div>
        <div class="orb exort"></div>
    </div>

    <header>
        <div class="logo">INVOKER <span>SPEED</span></div>
        <nav>
            <?php if ($user): ?>
                <span class="user-name">Привет, <?= htmlspecialchars($user['username']) ?></span>
                <a href="game.php" class="btn btn-primary">Играть</a>
                <a href="leaderboard.php" class="btn">Рейтинг</a>
                <a href="logout.php" class="btn btn-ghost">Выйти</a>
            <?php else: ?>
                <a href="login.php" class="btn">Войти</a>
                <a href="register.php" class="btn btn-primary">Регистрация</a>
                <a href="leaderboard.php" class="btn btn-ghost">Рейтинг</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="hero">
        <h1>Насколько быстро ты вызываешь скиллы?</h1>
        <p class="subtitle">1 минута. Максимум правильных комбо. Соревнуйся с другими.</p>

        <div class="skills-preview">
            <div class="skill-card"><span class="combo">QQQ</span><span class="name">Cold Snap</span></div>
            <div class="skill-card"><span class="combo">QQW</span><span class="name">Ghost Walk</span></div>
            <div class="skill-card"><span class="combo">QQE</span><span class="name">Ice Wall</span></div>
            <div class="skill-card"><span class="combo">WWW</span><span class="name">EMP</span></div>
            <div class="skill-card"><span class="combo">WWQ</span><span class="name">Tornado</span></div>
            <div class="skill-card"><span class="combo">WWE</span><span class="name">Alacrity</span></div>
            <div class="skill-card"><span class="combo">EEE</span><span class="name">Sun Strike</span></div>
            <div class="skill-card"><span class="combo">EEW</span><span class="name">Forge Spirit</span></div>
            <div class="skill-card"><span class="combo">EEQ</span><span class="name">Chaos Meteor</span></div>
            <div class="skill-card"><span class="combo">QWE</span><span class="name">Deafening Blast</span></div>
        </div>

        <?php if ($user): ?>
            <a href="game.php" class="btn btn-large btn-primary">Начать игру</a>
        <?php else: ?>
            <a href="register.php" class="btn btn-large btn-primary">Зарегистрироваться и играть</a>
        <?php endif; ?>
    </main>

    <footer>
        <p>Сайт для тренировки Invoker · XAMPP + PHP + MySQL</p>
    </footer>
</body>
</html>