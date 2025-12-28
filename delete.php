<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id > 0) {
        delete_recipe($id);
        header('Location: /index.php?status=deleted');
        exit;
    }
}

header('Location: /index.php');
exit;
