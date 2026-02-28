<?php

require __DIR__ . '/config/database.php';

$settings = load_settings($pdo);
$appName = !empty($settings['app_name']) ? $settings['app_name'] : 'Hotel Guest Portal';
$favicon = !empty($settings['favicon']) ? url('uploads/' . $settings['favicon']) : '';
$pageBackground = !empty($settings['background_image']) ? url('uploads/' . $settings['background_image']) : '';

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

$hasFeaturedEnabled = false;
try {
    $hasFeaturedEnabled = (bool)$pdo->query("SHOW COLUMNS FROM pages LIKE 'featured_image_enabled'")->fetch(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $hasFeaturedEnabled = false;
}

$selectFeaturedEnabled = $hasFeaturedEnabled ? 'featured_image_enabled' : '1 AS featured_image_enabled';

$stmt = $pdo->prepare('SELECT id, title, slug, content, featured_image, ' . $selectFeaturedEnabled . ', status, created_at FROM pages WHERE slug = :slug AND status = :status LIMIT 1');
$stmt->execute(['slug' => $slug, 'status' => 'published']);
$page = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$page) {
    http_response_code(404);
    echo 'Page not found';
    exit;
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></title>
    <?php if ($favicon): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($favicon, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(url('assets/css/page.css'), ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(url('assets/css/carousel.css'), ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body <?php echo $pageBackground ? 'style="background-image: url(\'' . htmlspecialchars($pageBackground, ENT_QUOTES, 'UTF-8') . '\'); background-size: cover; background-position: center;"' : ''; ?>>
<main class="page-container">
    <article class="page-article">
        <h1><?php echo htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php if ((int)$page['featured_image_enabled'] === 1 && !empty($page['featured_image'])): ?>
            <div class="page-featured-image">
                <img src="<?php echo htmlspecialchars(url('uploads/' . $page['featured_image']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
        <?php endif; ?>
        <div class="page-content">
            <?php echo $page['content']; ?>
        </div>
    </article>
</main>
<script src="<?php echo htmlspecialchars(url('assets/js/carousel.js'), ENT_QUOTES, 'UTF-8'); ?>"></script>
</body>
</html>
