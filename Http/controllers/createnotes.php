<?php

require BASE_PATH . 'config.php';
require BASE_PATH . 'routes.php';

$config = require BASE_PATH . 'config.php';
$dsn = 'mysql: ' . http_build_query($config['database'], '', ';');
$pdo = new PDO($dsn, $config['username'], $config['password']);



if ($_SERVER["REQUEST_METHOD"] == 'POST') {
  $body = $_POST['note'];
  $stmt = $pdo->prepare("INSERT INTO notes (body, user_id) values (:body, :user_id)");
  $stmt->execute([
    'body' => $body,
    'user_id' => 8
  ]);
  redirect('/');
}


require view('createnotes.view.php', []);
