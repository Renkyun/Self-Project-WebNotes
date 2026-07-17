<?php

function dd($key)
{
  var_dump($key);
  die();
}

function view($path, $attributes = [])
{
  extract($attributes);

  return BASE_PATH . 'Http/views/' . $path;
}
