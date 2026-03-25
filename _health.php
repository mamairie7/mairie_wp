<?php
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'ok' => true,
    'sodium_loaded' => extension_loaded('sodium'),
    'php_sapi' => php_sapi_name(),
    'php_ini_loaded_file' => php_ini_loaded_file(),
    'php_ini_scanned_files' => php_ini_scanned_files(),
], JSON_UNESCAPED_SLASHES);
