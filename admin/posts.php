<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT id, title, slug, status, created_at FROM posts ORDER BY created_at DESC');
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../layouts/admin_header.php';
include __DIR__ . '/../layouts/admin_sidebar.php';

?>
<div class="page-body">
    <div class="container-xl">
        <div class="page-header d-print-none">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">Posts</h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <a href="post_form.php" class="btn btn-primary">Tambah Post</a>
                </div>
            </div>
        </div>
        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($post['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($post['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="text-end">
                                        <a href="post_form.php?id=<?php echo (int)$post['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                        <a href="post_delete.php?id=<?php echo (int)$post['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus post ini?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include __DIR__ . '/../layouts/admin_footer.php';
