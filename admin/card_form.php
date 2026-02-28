<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$defaultButtonColor = '#f97316';
$hasButtonColor = false;
try {
    $hasButtonColor = (bool)$pdo->query("SHOW COLUMNS FROM cards LIKE 'button_color'")->fetch(PDO::FETCH_ASSOC);
    if (!$hasButtonColor) {
        $pdo->exec("ALTER TABLE cards ADD COLUMN button_color VARCHAR(20) NULL AFTER button_text");
        $hasButtonColor = (bool)$pdo->query("SHOW COLUMNS FROM cards LIKE 'button_color'")->fetch(PDO::FETCH_ASSOC);
    }
} catch (Throwable $e) {
    $hasButtonColor = false;
}

$stmtPages = $pdo->prepare('SELECT id, title FROM pages ORDER BY title ASC');
$stmtPages->execute();
$pages = $stmtPages->fetchAll(PDO::FETCH_ASSOC);

$card = [
    'title' => '',
    'description' => '',
    'button_text' => 'View',
    'button_color' => $defaultButtonColor,
    'background_image' => '',
    'page_id' => '',
    'sort_order' => 0,
    'status' => 'published',
];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM cards WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($data) {
        $card = $data;
        if (!isset($card['button_color']) || !$card['button_color']) {
            $card['button_color'] = $defaultButtonColor;
        }
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $buttonText = isset($_POST['button_text']) ? trim($_POST['button_text']) : '';
    $buttonColor = isset($_POST['button_color']) ? trim($_POST['button_color']) : $defaultButtonColor;
    $pageId = isset($_POST['page_id']) ? (int)$_POST['page_id'] : null;
    $sortOrder = isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0;
    $status = isset($_POST['status']) ? $_POST['status'] : 'draft';

    $backgroundImage = $card['background_image'];

    if (!preg_match('/^#(?:[0-9a-fA-F]{3}){1,2}$/', $buttonColor)) {
        $buttonColor = $defaultButtonColor;
    }

    if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['background_image']['tmp_name'];
        $fileName = $_FILES['background_image']['name'];
        $fileType = mime_content_type($fileTmp);

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($fileType, $allowedTypes, true)) {
            $error = 'Tipe file gambar tidak diperbolehkan';
        } else {
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $newName = 'card_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $dest = $uploadDir . $newName;
            if (move_uploaded_file($fileTmp, $dest)) {
                $backgroundImage = $newName;
            } else {
                $error = 'Gagal meng-upload gambar';
            }
        }
    }

    if (!$error) {
        if ($id) {
            $sql = 'UPDATE cards SET title = :title, description = :description, button_text = :button_text';
            if ($hasButtonColor) {
                $sql .= ', button_color = :button_color';
            }
            $sql .= ', background_image = :background_image, page_id = :page_id, sort_order = :sort_order, status = :status WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $params = [
                'title' => $title,
                'description' => $description,
                'button_text' => $buttonText,
                'background_image' => $backgroundImage,
                'page_id' => $pageId ?: null,
                'sort_order' => $sortOrder,
                'status' => $status,
                'id' => $id,
            ];
            if ($hasButtonColor) {
                $params['button_color'] = $buttonColor;
            }
            $stmt->execute($params);
        } else {
            $columns = ['title', 'description', 'button_text'];
            $values = [':title', ':description', ':button_text'];
            $params = [
                'title' => $title,
                'description' => $description,
                'button_text' => $buttonText,
                'background_image' => $backgroundImage,
                'page_id' => $pageId ?: null,
                'sort_order' => $sortOrder,
                'status' => $status,
            ];
            if ($hasButtonColor) {
                $columns[] = 'button_color';
                $values[] = ':button_color';
                $params['button_color'] = $buttonColor;
            }
            $columns[] = 'background_image';
            $columns[] = 'page_id';
            $columns[] = 'sort_order';
            $columns[] = 'status';
            $columns[] = 'created_at';
            $values[] = ':background_image';
            $values[] = ':page_id';
            $values[] = ':sort_order';
            $values[] = ':status';
            $values[] = 'NOW()';

            $sql = 'INSERT INTO cards (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $values) . ')';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }

        header('Location: ' . url('admin/cards.php'));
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
                    <h2 class="page-title"><?php echo $id ? 'Edit Card' : 'Tambah Card'; ?></h2>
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
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($card['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Button Text</label>
                                <input type="text" name="button_text" class="form-control" value="<?php echo htmlspecialchars($card['button_text'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Button Color</label>
                                <input type="color" name="button_color" class="form-control form-control-color" value="<?php echo htmlspecialchars($card['button_color'] ?? $defaultButtonColor, ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Page Link</label>
                                <select name="page_id" class="form-select">
                                    <option value="">- Pilih Page -</option>
                                    <?php foreach ($pages as $page): ?>
                                        <option value="<?php echo (int)$page['id']; ?>" <?php echo (int)$card['page_id'] === (int)$page['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Background Image</label>
                                <input type="file" name="background_image" class="form-control">
                                <?php if (!empty($card['background_image'])): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo htmlspecialchars(url('uploads/' . $card['background_image']), ENT_QUOTES, 'UTF-8'); ?>" alt="" style="max-width: 200px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control" value="<?php echo (int)$card['sort_order']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="draft" <?php echo $card['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo $card['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                                </select>
                            </div>
                            <div class="form-footer">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="<?php echo htmlspecialchars(url('admin/cards.php'), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-secondary">Batal</a>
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
