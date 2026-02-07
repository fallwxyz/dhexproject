<?php
$path = trim($_SERVER['REQUEST_URI'], '/');
$parts = explode('/', $path);

$path2 = $parts[1] ?? '';
$dir = __DIR__ . '/' . $path2;
include "dhextools/core.php";
?>