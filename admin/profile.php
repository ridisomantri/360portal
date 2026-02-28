<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$currentId = (int)($_SESSION['user_id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, name, email, avatar, role, created_at FROM users WHERE id = :id');
$stmt->execute(['id' => $currentId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: ' . url('admin/logout.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';

    if ($name === '') {
        $error = 'Name wajib diisi';
    }

    $avatar = $user['avatar'];
    if (!$error && isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['avatar']['tmp_name'];
        $originalName = $_FILES['avatar']['name'];
        $fileType = mime_content_type($fileTmp);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($fileType, $allowedTypes, true)) {
            $error = 'Tipe file avatar tidak diperbolehkan';
        } else {
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            if ($ext === 'jpeg') {
                $ext = 'jpg';
            }
            $newName = 'avatar_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $dest = $uploadDir . $newName;
            if (move_uploaded_file($fileTmp, $dest)) {
                $avatar = $newName;
            } else {
                $error = 'Gagal meng-upload avatar';
            }
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare('UPDATE users SET name = :name, avatar = :avatar WHERE id = :id');
        $stmt->execute([
            'name' => $name,
            'avatar' => $avatar ?: null,
            'id' => $currentId,
        ]);

        $_SESSION['user_name'] = $name;
        $_SESSION['user_avatar'] = $avatar;

        header('Location: ' . url('admin/profile.php'));
        exit;
    }
}

include __DIR__ . '/../layouts/admin_header.php';
include __DIR__ . '/../layouts/admin_sidebar.php';

?>
<div class="page-body">
    <div class="container-xl">
        <div class="page-header d-print-none">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">Profile</h2>
                </div>
            </div>
        </div>
        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>
                        <form method="post" enctype="multipart/form-data" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Avatar</label>
                                <input type="file" name="avatar" class="form-control">
                                <?php if (!empty($user['avatar'])): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo htmlspecialchars(url('uploads/' . $user['avatar']), ENT_QUOTES, 'UTF-8'); ?>" alt="" style="max-width: 80px; border-radius: 999px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="form-footer">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="<?php echo htmlspecialchars(url('admin/dashboard.php'), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include __DIR__ . '/../layouts/admin_footer.php';

