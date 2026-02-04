<?php
$base = __DIR__ . '/storage';
$path = $_POST['path'] ?? '';
$folder = trim($_POST['folder']);

$target = $base . ($path ? '/' . $path : '');

if ($folder && is_dir($target)) {
    mkdir($target . '/' . $folder);
}
