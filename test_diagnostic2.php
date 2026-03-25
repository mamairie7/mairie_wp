<?php
header('Content-Type: application/json; charset=utf-8');

$results = [];

// Step 1: Check PHP core
$results['step1_php'] = 'OK';
echo json_encode(['step' => 1, 'message' => 'PHP core working'], JSON_PRETTY_PRINT) . PHP_EOL;
ob_flush();
flush();

// Step 2: Load WordPress
$results['step2_wp_load'] = 'Starting...';
try {
    require __DIR__ . '/wp-load.php';
    $results['step2_wp_load'] = 'OK';
    echo json_encode(['step' => 2, 'message' => 'WordPress loaded'], JSON_PRETTY_PRINT) . PHP_EOL;
    ob_flush();
    flush();
} catch (Exception $e) {
    $results['step2_wp_load'] = 'FAILED: ' . $e->getMessage();
    echo json_encode(['step' => 2, 'error' => $e->getMessage()], JSON_PRETTY_PRINT) . PHP_EOL;
    ob_flush();
    flush();
    exit(1);
}

// Step 3: Check WordPress admin user
try {
    $wpUser = get_user_by('login', 'admin');
    $results['wp_admin_exists'] = (bool) $wpUser;
    if ($wpUser) {
        $results['wp_admin_id'] = $wpUser->ID;
        $results['wp_admin_email'] = $wpUser->user_email;
    }
    echo json_encode(['step' => 3, 'wp_admin_exists' => (bool) $wpUser], JSON_PRETTY_PRINT) . PHP_EOL;
    ob_flush();
    flush();
} catch (Exception $e) {
    echo json_encode(['step' => 3, 'error' => $e->getMessage()], JSON_PRETTY_PRINT) . PHP_EOL;
    ob_flush();
    flush();
}

// Step 4: Check Laravel Database
try {
    $mysqli = new mysqli('127.0.0.1', 'mairie_user', 'Baye1994@', 'mairie_laravel_db', 3306);
    if ($mysqli->connect_errno) {
        $results['laravel_db_ok'] = false;
        $results['laravel_db_error'] = $mysqli->connect_error;
        echo json_encode(['step' => 4, 'db_error' => $mysqli->connect_error], JSON_PRETTY_PRINT) . PHP_EOL;
    } else {
        $results['laravel_db_ok'] = true;
        echo json_encode(['step' => 4, 'db_ok' => true], JSON_PRETTY_PRINT) . PHP_EOL;
        $mysqli->close();
    }
    ob_flush();
    flush();
} catch (Exception $e) {
    echo json_encode(['step' => 4, 'error' => $e->getMessage()], JSON_PRETTY_PRINT) . JSON_EOL;
    ob_flush();
    flush();
}

echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
