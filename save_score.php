<?php
require_once 'config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['ok' => false, 'error' => 'Не авторизован']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$score = (int)($data['score'] ?? 0);
$correct = (int)($data['correct'] ?? 0);

if ($score < 0 || $correct < 0 || $score > 500) {
    echo json_encode(['ok' => false, 'error' => 'Некорректные данные']);
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare("INSERT INTO scores (user_id, score, correct_skills) VALUES (?, ?, ?)");
$stmt->execute([$_SESSION['user_id'], $score, $correct]);

echo json_encode(['ok' => true, 'score' => $score]);
?>