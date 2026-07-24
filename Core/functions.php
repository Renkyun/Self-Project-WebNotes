<?php

function dd($key)
{
  echo '<pre>';
  var_dump($key);
  echo '</pre>';
  die();
}

function view($path, $attributes = [])
{
  extract($attributes);

  return require BASE_PATH . 'Http/views/' . $path;
}

function redirect($path)
{
  header("location: " . $path);
  exit();
}
