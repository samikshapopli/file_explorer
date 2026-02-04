<?php
$base = __DIR__ . '/storage';
$path = $_GET['path'] ?? '';
$fullPath = $base . ($path ? '/' . $path : '');
$search = $_GET['search'] ?? '';


$items = scandir($fullPath);

echo "<div class='folder-grid'>";

foreach ($items as $item) {
    if ($item === '.' || $item === '..') continue;

    // 🔍 SEARCH FILTER
    if ($search && stripos($item, $search) === false) {
        continue;
    }

    $itemPath = $path ? $path . '/' . $item : $item;

    if (is_dir($fullPath . '/' . $item)) {
        echo "
        <div class='folder' onclick=\"openLocation('$itemPath')\">
            <i class='fa-solid fa-folder folder-icon'></i>
            <div class='name'>$item</div>

            <div class='item-actions'>
                <button onclick=\"event.stopPropagation(); renameItem('$itemPath')\">Rename</button>
                <button onclick=\"event.stopPropagation(); deleteItem('$itemPath')\">Delete</button>
            </div>
        </div>
        ";
    } else {
        echo "
        <div class='folder'>
            <i class='fa-solid fa-file other-icon'></i>
            <div class='name'>$item</div>

            <div class='item-actions'>
                <button onclick=\"renameItem('$itemPath')\">Rename</button>
                <button onclick=\"deleteItem('$itemPath')\">Delete</button>
            </div>
        </div>";
    }
}


echo "</div>";
