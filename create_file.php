<?php
$base = __DIR__ . '/storage';
$path = $_POST['path'] ?? '';
$file = trim($_POST['file']);

$target = $base . ($path ? '/' . $path : '');

if ($file && is_dir($target)) {
    file_put_contents($target . '/' . $file, "");
}
