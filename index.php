<?php
// Front controller: index.php?c=controller&a=action
session_start();
require __DIR__ . '/config/config.php';
spl_autoload_register(function ($cls) {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $f = __DIR__ . "/$dir/$cls.php";
        if (is_file($f)) { require $f; return; }
    }
});

$c = preg_replace('/[^a-z]/', '', strtolower($_GET['c'] ?? 'auth'));
$a = preg_replace('/[^a-zA-Z]/', '', $_GET['a'] ?? 'login');
$class = ucfirst($c) . 'Controller';

if (!class_exists($class) || !method_exists($class, $a)) {
    http_response_code(404);
    exit('Page not found');
}
(new $class())->$a();
