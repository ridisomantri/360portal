<?php

require __DIR__ . '/config/database.php';

$settings = load_settings($pdo);
$appName = !empty($settings['app_name']) ? $settings['app_name'] : 'Hotel Guest Portal';
$favicon = !empty($settings['favicon']) ? url('uploads/' . $settings['favicon']) : '';
$pageBackground = !empty($settings['background_image']) ? url('uploads/' . $settings['background_image']) : '';

$hasButtonColor = false;
try {
    $hasButtonColor = (bool)$pdo->query("SHOW COLUMNS FROM cards LIKE 'button_color'")->fetch(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $hasButtonColor = false;
}

$selectButtonColor = $hasButtonColor ? 'c.button_color' : 'NULL AS button_color';

$stmt = $pdo->prepare('SELECT c.id, c.title, c.description, c.button_text, ' . $selectButtonColor . ', c.background_image, c.sort_order, c.status, p.slug AS page_slug FROM cards c LEFT JOIN pages p ON c.page_id = p.id WHERE c.status = :status ORDER BY c.sort_order ASC, c.created_at DESC');
$stmt->execute(['status' => 'published']);
$cards = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></title>
    <?php if ($favicon): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($favicon, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(url('assets/css/landing.css'), ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body>
<main class="landing-container" <?php echo $pageBackground ? 'style="background-image: url(\'' . htmlspecialchars($pageBackground, ENT_QUOTES, 'UTF-8') . '\'); background-size: cover; background-position: center;"' : ''; ?>>
    <section class="cards-grid">
        <?php foreach ($cards as $card): ?>
            <?php if (!$card['page_slug']) continue; ?>
            <?php
            $buttonColor = $card['button_color'] ? $card['button_color'] : '#f97316';
            if (!preg_match('/^#(?:[0-9a-fA-F]{3}){1,2}$/', $buttonColor)) {
                $buttonColor = '#f97316';
            }
            ?>
            <article class="card" style="background-image: url('<?php echo htmlspecialchars(url('uploads/' . $card['background_image']), ENT_QUOTES, 'UTF-8'); ?>')">
                <div class="card-overlay">
                    <h2><?php echo htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p><?php echo htmlspecialchars($card['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <a class="card-button" style="background: <?php echo htmlspecialchars($buttonColor, ENT_QUOTES, 'UTF-8'); ?>;" href="<?php echo htmlspecialchars(url('page/' . $card['page_slug']), ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($card['button_text'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
