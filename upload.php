<?php
$base = __DIR__ . '/storage';
$path = $_POST['path'] ?? '';
$target = $base . ($path ? '/' . $path : '');

if (!is_dir($target)) exit;

move_uploaded_file(
    $_FILES['file']['tmp_name'],
    $target . '/' . basename($_FILES['file']['name'])
);
