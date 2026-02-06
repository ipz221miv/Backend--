<?php
function autoload($class): void
{
    $class = str_replace('\\', '/', $class);
    $path = __DIR__ . '/' . $class . '.php';

    if (file_exists($path)) {
        require_once $path;
    }
}

spl_autoload_register('autoload');
