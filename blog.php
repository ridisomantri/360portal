<?php

require __DIR__ . '/config/database.php';

$settings = load_settings($pdo);
$appName = !empty($settings['app_name']) ? $settings['app_name'] : 'Hotel Guest Portal';
$favicon = !empty($settings['favicon']) ? url('uploads/' . $settings['favicon']) : '';
$pageBackground = !empty($settings['background_image']) ? url('uploads/' . $settings['background_image']) : '';

$stmt = $pdo->prepare('SELECT id, title, slug, excerpt, featured_image, status, created_at FROM posts WHERE status = :status ORDER BY created_at DESC');
$stmt->execute(['status' => 'published']);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog - <?php echo htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></title>
    <?php if ($favicon): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($favicon, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(url('assets/css/blog.css'), ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body <?php echo $pageBackground ? 'style="background-image: url(\'' . htmlspecialchars($pageBackground, ENT_QUOTES, 'UTF-8') . '\'); background-size: cover; background-position: center;"' : ''; ?>>
<main class="blog-container">
    <section class="posts-list">
        <?php foreach ($posts as $post): ?>
            <article class="post-item">
                <h2>
                    <a href="<?php echo htmlspecialchars(url('blog/' . $post['slug']), ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </h2>
                <p class="post-meta"><?php echo htmlspecialchars($post['created_at'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php if (!empty($post['featured_image'])): ?>
                    <div class="post-featured-image">
                        <img src="<?php echo htmlspecialchars(url('uploads/' . $post['featured_image']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                <?php endif; ?>
                <p class="post-excerpt">
                    <?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <a class="post-readmore" href="<?php echo htmlspecialchars(url('blog/' . $post['slug']), ENT_QUOTES, 'UTF-8'); ?>">Read more</a>
            </article>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
