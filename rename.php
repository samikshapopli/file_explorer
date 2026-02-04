<?php
$base = __DIR__ . '/storage';

$old = $base . '/' . $_POST['old'];
$new = dirname($old) . '/' . $_POST['new'];

rename($old, $new);
