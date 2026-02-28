<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$currentId = (int)($_SESSION['user_id'] ?? 0);

if ($id && $id !== $currentId) {
    $stmt = $pdo->prepare('SELECT avatar FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if (!empty($user['avatar'])) {
            $projectRoot = realpath(__DIR__ . '/..');
            $avatarPath = $projectRoot ? ($projectRoot . '/uploads/' . $user['avatar']) : '';
            if (is_file($avatarPath)) {
                unlink($avatarPath);
            }
        }
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}

header('Location: ' . url('admin/users.php'));
exit;

