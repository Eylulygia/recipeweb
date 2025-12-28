<?php
$pageTitle = $pageTitle ?? 'Turkish Recipes';
if (!function_exists('current_user')) {
    @require_once __DIR__ . '/auth.php';
}
$user = function_exists('current_user') ? current_user() : null;
$breadcrumbs = $breadcrumbs ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <span class="logo-circle">TR</span>
            <div>
                <div class="brand-title">Turkish Recipes</div>
            </div>
        </div>
        <nav class="menu">
            <a href="/index.php">Home</a>
            <a href="/index.php#banner">Banner</a>
            <a href="/index.php#recipes">List</a>
            <a href="/index.php#search">Search</a>
            <a href="/recipe_form.php">Add</a>
        </nav>
        <nav class="actions">
            <?php if ($user): ?>
                <span class="user-pill">👤 <?= htmlspecialchars($user['email']) ?></span>
                <a class="button" href="/logout.php">Logout</a>
            <?php else: ?>
                <a class="button primary" href="/login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="page">
        <?php if (!empty($breadcrumbs)): ?>
            <div class="breadcrumbs">
                <?php foreach ($breadcrumbs as $i => $crumb): ?>
                    <?php if (!empty($crumb['url']) && $i < count($breadcrumbs) - 1): ?>
                        <a href="<?= htmlspecialchars($crumb['url']) ?>"><?= htmlspecialchars($crumb['label']) ?></a>
                        <span class="crumb-sep">›</span>
                    <?php else: ?>
                        <span class="crumb-current"><?= htmlspecialchars($crumb['label']) ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
