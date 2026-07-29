<?php
require BASE_PATH . 'config.php';
require BASE_PATH . 'routes.php';

$config = require BASE_PATH . 'config.php';
$dsn = 'mysql: ' . http_build_query($config['database'], '', ';');
$pdo = new PDO($dsn, $config['username'], $config['password']);

$ids = $_POST['deleteId'];
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$stmt = $pdo->prepare("DELETE FROM notes WHERE id in ($placeholders)");
$stmt->execute($ids);

redirect('/view');
