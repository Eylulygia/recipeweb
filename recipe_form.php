<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$pageTitle = $id ? 'Edit Recipe' : 'New Recipe';
$breadcrumbs = [
    ['label' => 'Home', 'url' => '/index.php'],
    ['label' => $id ? 'Edit Recipe' : 'Add Recipe'],
];

$recipe = [
    'title' => '',
    'description' => '',
    'ingredients' => '',
    'steps' => '',
    'prep_time' => '',
    'cook_time' => '',
    'difficulty' => 'Easy',
    'category' => 'General',
    'image_url' => '',
];

$errors = [];

function handle_image_upload(array $file, array &$errors): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed.';
        return null;
    }

    // Allow common formats; HEIC/HEIF for mobile shots, GIF for simple images.
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/heic' => 'heic',
        'image/heif' => 'heif',
        'image/gif' => 'gif',
    ];
    if (($file['size'] ?? 0) > 6 * 1024 * 1024) {
        $errors[] = 'Image is too big (max 6MB).';
        return null;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPEG, PNG, WebP, HEIC/HEIF, or GIF images are allowed.';
        return null;
    }

    $ext = $allowed[$mime];
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
            $errors[] = 'Upload directory could not be created (check permissions).';
            return null;
        }
    }
    if (!is_writable($uploadDir)) {
        $errors[] = 'Upload directory is not writable.';
        return null;
    }

    $filename = uniqid('img_', true) . '.' . $ext;
    $targetPath = $uploadDir . '/' . $filename;
    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'Upload failed: temporary file missing.';
        return null;
    }
    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $errors[] = 'Could not save the uploaded image (check permissions).';
        return null;
    }

    return '/uploads/' . $filename;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
    $recipe = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'ingredients' => trim($_POST['ingredients'] ?? ''),
        'steps' => trim($_POST['steps'] ?? ''),
        'prep_time' => (int) ($_POST['prep_time'] ?? 0),
        'cook_time' => (int) ($_POST['cook_time'] ?? 0),
        'difficulty' => $_POST['difficulty'] ?? 'Easy',
        'category' => trim($_POST['category'] ?? 'General'),
        'image_url' => trim($_POST['image_url'] ?? ''),
    ];

    $uploadedPath = handle_image_upload($_FILES['image'] ?? [], $errors);
    if ($uploadedPath) {
        $recipe['image_url'] = $uploadedPath;
    }

    if ($recipe['title'] === '') {
        $errors[] = 'Title is required.';
    }
    if ($recipe['description'] === '') {
        $errors[] = 'Please add a short description.';
    }
    if ($recipe['ingredients'] === '') {
        $errors[] = 'Add the ingredients.';
    }
    if ($recipe['steps'] === '') {
        $errors[] = 'Add the cooking steps.';
    }

    if (!$errors) {
        if ($id) {
            update_recipe($id, $recipe);
            header('Location: /index.php?status=updated');
            exit;
        }

        create_recipe($recipe);
        header('Location: /index.php?status=created');
        exit;
    }
} elseif ($id) {
    $existing = fetch_recipe($id);
    if (!$existing) {
        http_response_code(404);
        echo 'Tarif bulunamadı.';
        exit;
    }
    $recipe = $existing;
}

include __DIR__ . '/header.php';
?>

<section class="panel">
    <h1><?= $id ? 'Edit Recipe' : 'Add a New Recipe' ?></h1>
    <p class="muted">Write ingredients and steps in detail. Time values are in minutes.</p>

    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach ($errors as $error): ?>
                <div>• <?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>

        <div class="two-col">
            <div>
                <label for="title">Title</label>
                <input id="title" name="title" value="<?= htmlspecialchars($recipe['title']) ?>" required>
            </div>
            <div>
                <label for="category">Category</label>
                <input id="category" name="category" value="<?= htmlspecialchars($recipe['category']) ?>">
            </div>
        </div>

        <div class="two-col">
            <div>
                <label for="prep_time">Prep Time (min)</label>
                <input type="number" id="prep_time" name="prep_time" value="<?= htmlspecialchars($recipe['prep_time']) ?>" min="0">
            </div>
            <div>
                <label for="cook_time">Cook Time (min)</label>
                <input type="number" id="cook_time" name="cook_time" value="<?= htmlspecialchars($recipe['cook_time']) ?>" min="0">
            </div>
        </div>

        <div class="two-col">
            <div>
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty">
                    <?php foreach (['Easy', 'Medium', 'Hard'] as $level): ?>
                        <option value="<?= $level ?>" <?= $recipe['difficulty'] === $level ? 'selected' : '' ?>><?= $level ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="image_url">Cover image URL (optional)</label>
                <input id="image_url" name="image_url" value="<?= htmlspecialchars($recipe['image_url']) ?>" placeholder="https://...">
            </div>
        </div>

        <label for="image">Or upload an image (JPEG/PNG/WebP)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">

        <label for="description">Short Description</label>
        <textarea id="description" name="description" required><?= htmlspecialchars($recipe['description']) ?></textarea>

        <label for="ingredients">Ingredients (one per line)</label>
        <textarea id="ingredients" name="ingredients" required><?= htmlspecialchars($recipe['ingredients']) ?></textarea>

        <label for="steps">Steps</label>
        <textarea id="steps" name="steps" required><?= htmlspecialchars($recipe['steps']) ?></textarea>

        <div class="card-actions" style="margin-top:12px;">
            <a class="button" href="/index.php">Back to list</a>
            <button class="button primary" type="submit"><?= $id ? 'Update' : 'Save' ?></button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/footer.php'; ?>
