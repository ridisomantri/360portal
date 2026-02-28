<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
    $stmt = $pdo->prepare('DELETE FROM cards WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

header('Location: ' . url('admin/cards.php'));
exit;
