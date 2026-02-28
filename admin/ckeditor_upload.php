<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$funcNum = isset($_GET['CKEditorFuncNum']) ? $_GET['CKEditorFuncNum'] : '';

if (!isset($_FILES['upload']) || $_FILES['upload']['error'] !== UPLOAD_ERR_OK) {
    $message = 'File tidak valid';
    $fileUrl = '';
    header('Content-Type: text/html; charset=utf-8');
    echo '<script>window.parent.CKEDITOR.tools.callFunction(' . json_encode($funcNum) . ', ' . json_encode($fileUrl) . ', ' . json_encode($message) . ');</script>';
    exit;
}

$fileTmp = $_FILES['upload']['tmp_name'];
$originalName = $_FILES['upload']['name'];
$fileType = mime_content_type($fileTmp);

$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

if (!in_array($fileType, $allowedTypes, true)) {
    $message = 'Tipe file tidak diperbolehkan';
    $fileUrl = '';
    header('Content-Type: text/html; charset=utf-8');
    echo '<script>window.parent.CKEDITOR.tools.callFunction(' . json_encode($funcNum) . ', ' . json_encode($fileUrl) . ', ' . json_encode($message) . ');</script>';
    exit;
}

$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
if ($ext === 'jpeg') {
    $ext = 'jpg';
}

$newName = 'content_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

$dest = $uploadDir . $newName;
if (!move_uploaded_file($fileTmp, $dest)) {
    $message = 'Gagal menyimpan file';
    $fileUrl = '';
    header('Content-Type: text/html; charset=utf-8');
    echo '<script>window.parent.CKEDITOR.tools.callFunction(' . json_encode($funcNum) . ', ' . json_encode($fileUrl) . ', ' . json_encode($message) . ');</script>';
    exit;
}

$relativePath = 'uploads/' . $newName;
$fileUrl = url($relativePath);

$stmt = $pdo->prepare('INSERT INTO media (file_name, file_path, file_type, uploaded_at) VALUES (:file_name, :file_path, :file_type, NOW())');
$stmt->execute([
    'file_name' => $newName,
    'file_path' => $relativePath,
    'file_type' => $fileType,
]);

header('Content-Type: text/html; charset=utf-8');
echo '<script>window.parent.CKEDITOR.tools.callFunction(' . json_encode($funcNum) . ', ' . json_encode($fileUrl) . ', ' . json_encode('') . ');</script>';

