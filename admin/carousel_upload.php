<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'File tidak valid']);
    exit;
}

$fileTmp = $_FILES['file']['tmp_name'];
$originalName = $_FILES['file']['name'];
$fileType = mime_content_type($fileTmp);

$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
if (!in_array($fileType, $allowedTypes, true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Tipe file tidak diperbolehkan']);
    exit;
}

$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
if ($ext === 'jpeg') {
    $ext = 'jpg';
}

$newName = 'carousel_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

$dest = $uploadDir . $newName;
if (!move_uploaded_file($fileTmp, $dest)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Gagal menyimpan file']);
    exit;
}

$relativePath = 'uploads/' . $newName;
$fileUrl = url($relativePath);

try {
    $stmt = $pdo->prepare('INSERT INTO media (file_name, file_path, file_type, uploaded_at) VALUES (:file_name, :file_path, :file_type, NOW())');
    $stmt->execute([
        'file_name' => $newName,
        'file_path' => $relativePath,
        'file_type' => $fileType,
    ]);
} catch (Throwable $e) {
}

echo json_encode(['ok' => true, 'url' => $fileUrl, 'file_name' => $newName, 'file_path' => $relativePath]);

