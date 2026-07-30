<?php
require BASE_PATH . 'config.php';
require BASE_PATH . 'routes.php';

$config = require BASE_PATH . 'config.php';
$dsn = 'mysql: ' . http_build_query($config['database'], '', ';');
$pdo = new PDO($dsn, $config['username'], $config['password']);

$id = $_POST['id'];
$body = $_POST['body'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $stmt = $pdo->prepare('UPDATE notes SET body = :body where id = :id');
  $stmt->execute([
    'body' => $body,
    'id' => $id
  ]);
  redirect('/note?id=' . $id);
}
