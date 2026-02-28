<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
    $stmt = $pdo->prepare('SELECT file_path FROM media WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $media = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($media) {
        $projectRoot = realpath(__DIR__ . '/..');
        $relativePath = ltrim($media['file_path'], '/');
        $filePath = $projectRoot ? ($projectRoot . '/' . $relativePath) : '';
        if (is_file($filePath)) {
            unlink($filePath);
        }

        $stmt = $pdo->prepare('DELETE FROM media WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}

header('Location: ' . url('admin/media.php'));
exit;
