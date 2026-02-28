<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT id, file_name, file_path, file_type, uploaded_at FROM media ORDER BY uploaded_at DESC');
$mediaItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../layouts/admin_header.php';
include __DIR__ . '/../layouts/admin_sidebar.php';

?>
<div class="page-body">
    <div class="container-xl">
        <div class="page-header d-print-none">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">Media Library</h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <a href="media_upload.php" class="btn btn-primary">Upload Media</a>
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
                                    <th>Preview</th>
                                    <th>File Name</th>
                                    <th>Type</th>
                                    <th>Uploaded</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($mediaItems as $media): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo htmlspecialchars(url($media['file_path']), ENT_QUOTES, 'UTF-8'); ?>" alt="" style="height: 40px;">
                                    </td>
                                    <td><?php echo htmlspecialchars($media['file_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($media['file_type'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($media['uploaded_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="text-end">
                                        <a href="media_delete.php?id=<?php echo (int)$media['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus media ini?')">Delete</a>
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
