<?php
$base = __DIR__ . '/storage';
$path = $base . '/' . $_POST['path'];

if (is_dir($path)) {
    rmdir($path); // only empty folders
} else {
    unlink($path);
}
