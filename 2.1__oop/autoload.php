<?php declare(strict_types=1);

function load($className) : void
{
    $file = str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require_once($file);
    }
}

spl_autoload_register('load');