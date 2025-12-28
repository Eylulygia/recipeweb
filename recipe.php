<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$recipe = $id ? fetch_recipe($id) : null;

if (!$recipe) {
    http_response_code(404);
    echo 'Recipe not found.';
    exit;
}

$pageTitle = $recipe['title'];
$breadcrumbs = [
    ['label' => 'Home', 'url' => '/index.php'],
    ['label' => $recipe['title']],
];

include __DIR__ . '/header.php';
?>

<section class="panel">
    <div class="two-col" style="align-items:flex-start; gap:18px;">
        <div>
            <div class="chip"><?= htmlspecialchars($recipe['category'] ?: 'General') ?></div>
            <h1><?= htmlspecialchars($recipe['title']) ?></h1>
            <div class="meta" style="margin-bottom:12px;">
                <span>Prep: <?= (int) $recipe['prep_time'] ?> min</span>
                <span>Cook: <?= (int) $recipe['cook_time'] ?> min</span>
                <span>Difficulty: <?= htmlspecialchars($recipe['difficulty']) ?></span>
            </div>
            <p class="muted"><?= nl2br(htmlspecialchars($recipe['description'])) ?></p>

            <h3>Ingredients</h3>
            <ul class="list">
                <?php foreach (preg_split('/\\r?\\n/', $recipe['ingredients']) as $item): ?>
                    <?php if (trim($item) === '') continue; ?>
                    <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
            </ul>

            <h3>Steps</h3>
            <ol class="list ordered">
                <?php foreach (preg_split('/\\r?\\n/', $recipe['steps']) as $step): ?>
                    <?php if (trim($step) === '') continue; ?>
                    <li><?= htmlspecialchars($step) ?></li>
                <?php endforeach; ?>
            </ol>

            <div class="card-actions" style="margin-top:14px;">
                <a class="button" href="/index.php#recipes">Back to list</a>
                <a class="button primary" href="/recipe_form.php?id=<?= $recipe['id'] ?>">Edit</a>
            </div>
        </div>

        <?php if (!empty($recipe['image_url'])): ?>
            <img class="card-image large" src="<?= htmlspecialchars($recipe['image_url']) ?>" alt="<?= htmlspecialchars($recipe['title']) ?>">
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
