<?php

$config = require __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    global $config;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $config['db_host'],
        $config['db_name'],
        $config['db_charset']
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], $options);
    return $pdo;
}

function fetch_recipes(string $search = ''): array
{
    $pdo = db();

    if ($search !== '') {
        $stmt = $pdo->prepare(
            'SELECT * FROM recipes WHERE title LIKE :term OR category LIKE :term ORDER BY created_at DESC'
        );
        $stmt->execute([':term' => '%' . $search . '%']);
        return $stmt->fetchAll();
    }

    return $pdo->query('SELECT * FROM recipes ORDER BY created_at DESC')->fetchAll();
}

function fetch_recipe(int $id): ?array
{
    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM recipes WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $recipe = $stmt->fetch();
    return $recipe ?: null;
}

function create_recipe(array $data): int
{
    $pdo = db();
    $stmt = $pdo->prepare(
        'INSERT INTO recipes (title, description, ingredients, steps, prep_time, cook_time, difficulty, category, image_url)
         VALUES (:title, :description, :ingredients, :steps, :prep_time, :cook_time, :difficulty, :category, :image_url)'
    );

    $stmt->execute([
        ':title' => $data['title'],
        ':description' => $data['description'],
        ':ingredients' => $data['ingredients'],
        ':steps' => $data['steps'],
        ':prep_time' => $data['prep_time'] ?: 0,
        ':cook_time' => $data['cook_time'] ?: 0,
        ':difficulty' => $data['difficulty'],
        ':category' => $data['category'],
        ':image_url' => $data['image_url'],
    ]);

    return (int) $pdo->lastInsertId();
}

function update_recipe(int $id, array $data): void
{
    $pdo = db();
    $stmt = $pdo->prepare(
        'UPDATE recipes SET
            title = :title,
            description = :description,
            ingredients = :ingredients,
            steps = :steps,
            prep_time = :prep_time,
            cook_time = :cook_time,
            difficulty = :difficulty,
            category = :category,
            image_url = :image_url
         WHERE id = :id'
    );

    $stmt->execute([
        ':id' => $id,
        ':title' => $data['title'],
        ':description' => $data['description'],
        ':ingredients' => $data['ingredients'],
        ':steps' => $data['steps'],
        ':prep_time' => $data['prep_time'] ?: 0,
        ':cook_time' => $data['cook_time'] ?: 0,
        ':difficulty' => $data['difficulty'],
        ':category' => $data['category'],
        ':image_url' => $data['image_url'],
    ]);
}

function delete_recipe(int $id): void
{
    $pdo = db();
    $stmt = $pdo->prepare('DELETE FROM recipes WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function fetch_recipes_paginated(string $search, int $page, int $pageSize = 6): array
{
    $pdo = db();
    $page = max(1, $page);
    $pageSize = max(1, $pageSize);
    $offset = ($page - 1) * $pageSize;

    $params = [];
    $where = '';
    if ($search !== '') {
        $where = 'WHERE title LIKE :term OR category LIKE :term';
        $params[':term'] = '%' . $search . '%';
    }

    $countSql = 'SELECT COUNT(*) FROM recipes ' . $where;
    $countStmt = $pdo->prepare($countSql);
    foreach ($params as $key => $value) {
        $countStmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $countStmt->execute();
    $total = (int) $countStmt->fetchColumn();

    $sql = 'SELECT * FROM recipes ' . $where . ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset';
    $stmt = $pdo->prepare($sql);
    if (isset($params[':term'])) {
        $stmt->bindValue(':term', $params[':term'], PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $pageSize, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
        'items' => $stmt->fetchAll(),
        'total' => $total,
        'page' => $page,
        'pageSize' => $pageSize,
    ];
}

function find_user_by_email(string $email): ?array
{
    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();
    return $user ?: null;
}
