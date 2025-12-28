<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require_login();

$search = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$pageSize = 2;
$data = fetch_recipes_paginated($search, $page, $pageSize);
$recipes = $data['items'];
$total = $data['total'];
$totalPages = (int) ceil($total / $pageSize);
$pageTitle = 'Recipe List';
$breadcrumbs = [
    ['label' => 'Home'],
];

function excerpt(string $text, int $limit = 180): string
{
    if (function_exists('mb_strlen')) {
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        return mb_substr($text, 0, $limit) . '...';
    }

    if (strlen($text) <= $limit) {
        return $text;
    }

    return substr($text, 0, $limit) . '...';
}

include __DIR__ . '/header.php';
?>

<section id="banner" class="panel banner">
    <div class="slider">
        <div class="slide" style="background-image: url('/uploads/lahmacun.png');">
            <div class="slide-overlay">
                <h2>Lahmacun</h2>
                <p>Spiced minced lamb on crispy flatbread with lemon.</p>
            </div>
        </div>
        <div class="slide" style="background-image: url('/uploads/bkl.png');">
            <div class="slide-overlay">
                <h2>Baklava</h2>
                <p>Layered filo, pistachios, and bright lemon syrup.</p>
            </div>
        </div>
        <div class="slide" style="background-image: url('/uploads/iskenderkebap.png');">
            <div class="slide-overlay">
                <h2>Iskender Kebab</h2>
                <p>Döner over pide with tomato sauce and browned butter.</p>
            </div>
        </div>
    </div>
    <div class="banner-text">
        <h1>Turkish Recipes Hub</h1>
        <p class="muted">Only allowed users can browse, add, and edit. Dive into street food, kebabs, and desserts.</p>
        <div class="banner-actions">
            <a class="button primary" href="#recipes">Browse List</a>
            <a class="button" href="/recipe_form.php">Add New</a>
        </div>
    </div>
</section>

<section id="recipes" class="panel">
    <h1>Recipes</h1>
    <p class="muted">Search Turkish classics, add new dishes, or edit existing ones.</p>

    <?php if ($status): ?>
        <div class="status">
            <?= $status === 'created' ? 'Recipe added.' : ($status === 'updated' ? 'Recipe updated.' : 'Recipe deleted.'); ?>
        </div>
    <?php endif; ?>

    <form id="search" class="search" method="get" action="/index.php#recipes">
        <input type="text" name="q" placeholder="Search by title or category..." value="<?= htmlspecialchars($search) ?>">
        <button class="button primary" type="submit">Search</button>
        <?php if ($search): ?>
            <a class="button" href="/index.php#recipes">Clear</a>
        <?php endif; ?>
        <a class="button" href="/recipe_form.php">+ Add Recipe</a>
    </form>

    <?php if (empty($recipes)): ?>
        <div class="muted">No recipes yet. Add your first Turkish dish.</div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($recipes as $recipe): ?>
                <article class="card">
                    <?php if (!empty($recipe['image_url'])): ?>
                        <a href="/recipe.php?id=<?= $recipe['id'] ?>" class="card-image-link">
                            <img class="card-image" src="<?= htmlspecialchars($recipe['image_url']) ?>" alt="<?= htmlspecialchars($recipe['title']) ?>">
                        </a>
                    <?php endif; ?>
                    <div class="chip"><?= htmlspecialchars($recipe['category'] ?: 'General') ?></div>
                    <h3><a class="title-link" href="/recipe.php?id=<?= $recipe['id'] ?>"><?= htmlspecialchars($recipe['title']) ?></a></h3>
                    <div class="meta">
                        <span>Prep: <?= (int) $recipe['prep_time'] ?> min</span>
                        <span>Cook: <?= (int) $recipe['cook_time'] ?> min</span>
                        <span>Difficulty: <?= htmlspecialchars($recipe['difficulty']) ?></span>
                    </div>
                    <p class="muted"><?= nl2br(htmlspecialchars(excerpt($recipe['description'], 180))) ?></p>
                    <div class="card-actions">
                        <a class="button" href="/recipe_form.php?id=<?= $recipe['id'] ?>">Edit</a>
                        <form method="post" action="/delete.php" onsubmit="return confirm('Delete this recipe?');">
                            <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                            <button class="button danger" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a class="page-link <?= $p === $page ? 'active' : '' ?>"
                       href="/index.php?page=<?= $p ?>&q=<?= urlencode($search) ?>#recipes">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/footer.php'; ?>
