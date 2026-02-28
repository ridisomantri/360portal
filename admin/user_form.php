<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$user = [
    'name' => '',
    'email' => '',
    'role' => 'admin',
    'avatar' => '',
];

if ($id) {
    $stmt = $pdo->prepare('SELECT id, name, email, role, avatar FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($data) {
        $user = $data;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $role = isset($_POST['role']) ? trim($_POST['role']) : 'admin';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($name === '' || $email === '') {
        $error = 'Name dan email wajib diisi';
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
        if (!$id && $password === '') {
            $error = 'Password wajib diisi untuk user baru';
        }
    }

    if (!$error) {
        try {
            if ($id) {
                $sql = 'UPDATE users SET name = :name, email = :email, role = :role, avatar = :avatar';
                $params = [
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
                    'avatar' => $avatar,
                    'id' => $id,
                ];
                if ($password !== '') {
                    $sql .= ', password = :password';
                    $params['password'] = password_hash($password, PASSWORD_BCRYPT);
                }
                $sql .= ' WHERE id = :id';
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
            } else {
                $stmt = $pdo->prepare('INSERT INTO users (name, email, password, avatar, role, created_at) VALUES (:name, :email, :password, :avatar, :role, NOW())');
                $stmt->execute([
                    'name' => $name,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_BCRYPT),
                    'avatar' => $avatar ?: null,
                    'role' => $role,
                ]);
            }

            if ((int)($_SESSION['user_id'] ?? 0) === $id) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_avatar'] = $avatar;
                $_SESSION['user_role'] = $role;
            }

            header('Location: ' . url('admin/users.php'));
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan user (email mungkin sudah digunakan)';
        }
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
                    <h2 class="page-title"><?php echo $id ? 'Edit User' : 'Tambah User'; ?></h2>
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
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select">
                                    <option value="admin" <?php echo ($user['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    <option value="editor" <?php echo ($user['role'] ?? '') === 'editor' ? 'selected' : ''; ?>>Editor</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><?php echo $id ? 'Password (kosongkan jika tidak diubah)' : 'Password'; ?></label>
                                <input type="password" name="password" class="form-control" <?php echo $id ? '' : 'required'; ?>>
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
                                <a href="<?php echo htmlspecialchars(url('admin/users.php'), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-secondary">Batal</a>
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

