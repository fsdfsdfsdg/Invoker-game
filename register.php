<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Имя пользователя должно быть от 3 до 50 символов';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не короче 6 символов';
    } elseif ($password !== $password2) {
        $error = 'Пароли не совпадают';
    } else {
        $pdo = getDB();
        // Проверка уникальности
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Такое имя или email уже заняты';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hash]);
            $success = 'Регистрация успешна! Теперь можно войти.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — Invoker Speed</title>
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
            <a href="login.php" class="btn">Войти</a>
            <a href="leaderboard.php" class="btn btn-ghost">Рейтинг</a>
        </nav>
    </header>

    <main class="auth-box">
        <h1>Регистрация</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <p><a href="login.php" class="btn btn-primary">Перейти ко входу</a></p>
        <?php else: ?>
            <form method="POST" class="auth-form">
                <label>
                    Имя пользователя
                    <input type="text" name="username" required minlength="3" maxlength="50" 
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </label>
                <label>
                    Email
                    <input type="email" name="email" required 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </label>
                <label>
                    Пароль
                    <input type="password" name="password" required minlength="6">
                </label>
                <label>
                    Повтори пароль
                    <input type="password" name="password2" required minlength="6">
                </label>
                <button type="submit" class="btn btn-primary btn-block">Создать аккаунт</button>
            </form>
            <p class="auth-link">Уже есть аккаунт? <a href="login.php">Войти</a></p>
        <?php endif; ?>
    </main>
</body>
</html>