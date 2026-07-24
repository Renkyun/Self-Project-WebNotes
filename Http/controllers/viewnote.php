<?php

require BASE_PATH . 'config.php';
require BASE_PATH . 'routes.php';

$config = require BASE_PATH . 'config.php';
$dsn = 'mysql: ' . http_build_query($config['database'], '', ';');
$pdo = new PDO($dsn, $config['username'], $config['password']);

require BASE_PATH . 'config.php';
require BASE_PATH . 'routes.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * from notes where id = :id");
$stmt->execute([
  'id' => $id
]);

$note = $stmt->fetch(PDO::FETCH_ASSOC);

require view('viewnote.view.php', [
  'note' => $note
]);
