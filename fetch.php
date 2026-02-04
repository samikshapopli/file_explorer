<?php
$base = __DIR__ . '/storage';
$path = $_GET['path'] ?? '';

$fullPath = $base . ($path ? '/' . $path : '');

if ($path === '') {
    // THIS PC VIEW
    $drives = scandir($base);
    foreach ($drives as $d) {
        if ($d == '.' || $d == '..') continue;
        echo "
        <div class='item' onclick=\"openFolder('$d')\">
            <div class='icon'>💽</div>
            <div class='name'>$d</div>
        </div>";
    }
    exit;
}

$items = scandir($fullPath);
foreach ($items as $item) {
    if ($item == '.' || $item == '..') continue;

    $itemPath = $path . '/' . $item;
    $real = $fullPath . '/' . $item;

    if (is_dir($real)) {
        echo "
        <div class='item' onclick=\"openFolder('$itemPath')\">
            <div class='icon'>📁</div>
            <div class='name'>$item</div>
        </div>";
    } else {
        echo "
        <div class='item'>
            <div class='icon'>📄</div>
            <div class='name'>$item</div>
        </div>";
    }
}
