<?php

const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . 'Core/functions.php';

require BASE_PATH . 'routes.php';


$uri = parse_url($_SERVER['REQUEST_URI'])['path'];


if (! array_key_exists($uri, $routes)) {
  die();
}

require BASE_PATH . 'Http/controllers/' . $routes[$uri];
