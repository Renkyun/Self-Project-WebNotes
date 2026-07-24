<?php

require BASE_PATH . 'config.php';
require BASE_PATH . 'routes.php';

$config = require BASE_PATH . 'config.php';
$dsn = 'mysql: ' . http_build_query($config['database'], '', ';');
$pdo = new PDO($dsn, $config['username'], $config['password']);

require BASE_PATH . 'config.php';
require BASE_PATH . 'routes.php';


$notes = $pdo->query('SELECT * FROM notes')->fetchAll(PDO::FETCH_ASSOC);

require view('viewnotes.view.php', [
  'notes' => $notes
]);
