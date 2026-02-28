<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT c.id, c.title, c.description, c.button_text, c.background_image, c.sort_order, c.status, p.title AS page_title FROM cards c LEFT JOIN pages p ON c.page_id = p.id ORDER BY c.sort_order ASC, c.created_at DESC');
$cards = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../layouts/admin_header.php';
include __DIR__ . '/../layouts/admin_sidebar.php';

?>
<div class="page-body">
    <div class="container-xl">
        <div class="page-header d-print-none">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">Cards</h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <a href="card_form.php" class="btn btn-primary">Tambah Card</a>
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
                                    <th>Page</th>
                                    <th>Sort</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($cards as $card): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($card['page_title'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo (int)$card['sort_order']; ?></td>
                                    <td><?php echo htmlspecialchars($card['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="text-end">
                                        <a href="card_form.php?id=<?php echo (int)$card['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                        <a href="card_delete.php?id=<?php echo (int)$card['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus card ini?')">Delete</a>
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
