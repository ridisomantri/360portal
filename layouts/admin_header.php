<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$appName = 'Hotel Guest CMS';
$faviconHref = '';
if (isset($pdo) && $pdo instanceof PDO) {
    $settings = load_settings($pdo);
    if (!empty($settings['app_name'])) {
        $appName = $settings['app_name'];
    }
    if (!empty($settings['favicon'])) {
        $faviconHref = url('uploads/' . $settings['favicon']);
    }
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - <?php echo htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></title>
    <?php if ($faviconHref): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($faviconHref, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css" rel="stylesheet">
</head>
<body>
<div class="page">
    <header class="navbar navbar-expand-md navbar-light d-none d-lg-flex d-print-none">
        <div class="container-xl">
            <div class="navbar-brand">
                <?php echo htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <div class="navbar-nav flex-row order-md-last">
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                        <span class="avatar avatar-sm" style="background-image: url('<?php echo $_SESSION['user_avatar'] ? htmlspecialchars(url('uploads/' . $_SESSION['user_avatar']), ENT_QUOTES, 'UTF-8') : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['user_name']); ?>')"></span>
                        <div class="d-none d-xl-block ps-2">
                            <div><?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <a href="profile.php" class="dropdown-item">Profile</a>
                        <a href="change-password.php" class="dropdown-item">Change Password</a>
                        <div class="dropdown-divider"></div>
                        <a href="logout.php" class="dropdown-item">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="page-wrapper">
