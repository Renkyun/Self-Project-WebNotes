<?php

const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . 'Core/functions.php';
require BASE_PATH . 'config.php';
require BASE_PATH . 'routes.php';

$config = require BASE_PATH . 'config.php';

$pdo = new PDO($config . );

$db = $pdo->query('SELECT * FROM notes where id = 1')->fetch(PDO::FETCH_ASSOC);
dd($db);

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];


if (! array_key_exists($uri, $routes)) {
  die();
}

require BASE_PATH . 'Http/controllers/' . $routes[$uri];
