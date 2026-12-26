<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$login || !$password) {
        $error = 'Заполни все поля';
    } else {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: game.php');
            exit;
        } else {
            $error = 'Неверный логин или пароль';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — Invoker Speed</title>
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
            <a href="register.php" class="btn btn-primary">Регистрация</a>
            <a href="leaderboard.php" class="btn btn-ghost">Рейтинг</a>
        </nav>
    </header>

    <main class="auth-box">
        <h1>Вход</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <label>
                Имя или email
                <input type="text" name="login" required 
                       value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
            </label>
            <label>
                Пароль
                <input type="password" name="password" required>
            </label>
            <button type="submit" class="btn btn-primary btn-block">Войти</button>
        </form>
        <p class="auth-link">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
    </main>
</body>
</html>