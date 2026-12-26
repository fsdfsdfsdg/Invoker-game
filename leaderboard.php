<?php
require_once 'config.php';
$user = currentUser();

$pdo = getDB();

// Топ-20 лучших результатов
$stmt = $pdo->query("
    SELECT s.score, s.correct_skills, s.played_at, u.username
    FROM scores s
    JOIN users u ON u.id = s.user_id
    ORDER BY s.score DESC, s.played_at ASC
    LIMIT 20
");
$topScores = $stmt->fetchAll();

// Лучший результат текущего пользователя
$myBest = null;
if ($user) {
    $stmt = $pdo->prepare("
        SELECT score, correct_skills, played_at 
        FROM scores 
        WHERE user_id = ? 
        ORDER BY score DESC 
        LIMIT 1
    ");
    $stmt->execute([$user['id']]);
    $myBest = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Рейтинг — Invoker Speed</title>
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
            <?php if ($user): ?>
                <span class="user-name"><?= htmlspecialchars($user['username']) ?></span>
                <a href="game.php" class="btn btn-primary">Играть</a>
                <a href="logout.php" class="btn btn-ghost">Выйти</a>
            <?php else: ?>
                <a href="login.php" class="btn">Войти</a>
                <a href="register.php" class="btn btn-primary">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="leaderboard-container">
        <h1>Таблица лидеров</h1>
        <p class="subtitle">Лучшие результаты за 1 минуту</p>

        <?php if ($myBest): ?>
            <div class="my-best">
                Твой лучший результат: <strong><?= (int)$myBest['score'] ?></strong> очков
                (<?= (int)$myBest['correct_skills'] ?> скиллов)
            </div>
        <?php endif; ?>

        <?php if (empty($topScores)): ?>
            <p class="empty">Пока никто не играл. Будь первым!</p>
        <?php else: ?>
            <table class="leaderboard-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Игрок</th>
                        <th>Очки</th>
                        <th>Скиллы</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topScores as $i => $row): ?>
                        <tr class="<?= ($user && $row['username'] === $user['username']) ? 'me' : '' ?>">
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td class="score-cell"><?= (int)$row['score'] ?></td>
                            <td><?= (int)$row['correct_skills'] ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($row['played_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="center-btn">
            <?php if ($user): ?>
                <a href="game.php" class="btn btn-large btn-primary">Играть</a>
            <?php else: ?>
                <a href="register.php" class="btn btn-large btn-primary">Зарегистрироваться</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>