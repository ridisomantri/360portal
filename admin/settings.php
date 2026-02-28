<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS settings (
        id INT PRIMARY KEY,
        app_name VARCHAR(255) NOT NULL,
        background_image VARCHAR(255) NULL,
        favicon VARCHAR(255) NULL,
        updated_at DATETIME NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
);

$pdo->exec("INSERT IGNORE INTO settings (id, app_name, background_image, favicon, updated_at) VALUES (1, 'Hotel Guest CMS', NULL, NULL, NOW())");

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appName = isset($_POST['app_name']) ? trim($_POST['app_name']) : '';
    if ($appName === '') {
        $appName = 'Hotel Guest CMS';
    }

    $stmt = $pdo->query('SELECT background_image, favicon FROM settings WHERE id = 1');
    $current = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['background_image' => null, 'favicon' => null];

    $backgroundImage = $current['background_image'];
    $favicon = $current['favicon'];

    if (isset($_POST['remove_background'])) {
        $backgroundImage = null;
    }

    if (isset($_POST['remove_favicon'])) {
        $favicon = null;
    }

    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['background_image']['tmp_name'];
        $originalName = $_FILES['background_image']['name'];
        $fileType = mime_content_type($fileTmp);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($fileType, $allowedTypes, true)) {
            $error = 'Tipe background tidak diperbolehkan';
        } else {
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            if ($ext === 'jpeg') {
                $ext = 'jpg';
            }
            $newName = 'bg_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($fileTmp, $uploadDir . $newName)) {
                $backgroundImage = $newName;
            } else {
                $error = 'Gagal meng-upload background';
            }
        }
    }

    if (!$error && isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['favicon']['tmp_name'];
        $originalName = $_FILES['favicon']['name'];
        $fileType = mime_content_type($fileTmp);
        $allowedTypes = ['image/png', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/svg+xml', 'image/webp'];

        if (!in_array($fileType, $allowedTypes, true)) {
            $error = 'Tipe favicon tidak diperbolehkan';
        } else {
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            if ($ext === 'jpeg') {
                $ext = 'jpg';
            }
            $newName = 'favicon_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($fileTmp, $uploadDir . $newName)) {
                $favicon = $newName;
            } else {
                $error = 'Gagal meng-upload favicon';
            }
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare('UPDATE settings SET app_name = :app_name, background_image = :background_image, favicon = :favicon, updated_at = NOW() WHERE id = 1');
        $stmt->execute([
            'app_name' => $appName,
            'background_image' => $backgroundImage,
            'favicon' => $favicon,
        ]);
        header('Location: ' . url('admin/settings.php'));
        exit;
    }
}

$settings = load_settings($pdo);

include __DIR__ . '/../layouts/admin_header.php';
include __DIR__ . '/../layouts/admin_sidebar.php';

?>
<div class="page-body">
    <div class="container-xl">
        <div class="page-header d-print-none">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">Settings</h2>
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
                                <label class="form-label">Nama Aplikasi</label>
                                <input type="text" name="app_name" class="form-control" value="<?php echo htmlspecialchars($settings['app_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Background Halaman</label>
                                <input type="file" name="background_image" class="form-control">
                                <?php if (!empty($settings['background_image'])): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo htmlspecialchars(url('uploads/' . $settings['background_image']), ENT_QUOTES, 'UTF-8'); ?>" alt="" style="max-width: 240px; border-radius: 8px;">
                                    </div>
                                    <label class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_background" value="1">
                                        <span class="form-check-label">Hapus background</span>
                                    </label>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Favicon</label>
                                <input type="file" name="favicon" class="form-control">
                                <?php if (!empty($settings['favicon'])): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo htmlspecialchars(url('uploads/' . $settings['favicon']), ENT_QUOTES, 'UTF-8'); ?>" alt="" style="max-width: 48px;">
                                    </div>
                                    <label class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_favicon" value="1">
                                        <span class="form-check-label">Hapus favicon</span>
                                    </label>
                                <?php endif; ?>
                            </div>

                            <div class="form-footer">
                                <button type="submit" class="btn btn-primary">Simpan</button>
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
