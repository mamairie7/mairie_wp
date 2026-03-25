<?php
header('Content-Type: application/json; charset=utf-8');

$results = [];

try {
    require __DIR__ . '/wp-load.php';
    
    // WordPress admin password check.
    $wpUser = get_user_by('login', 'admin');
    $results['wp_admin_exists'] = (bool) $wpUser;
    $results['wp_admin_password_ok'] = $wpUser ? wp_check_password('Baye1994@', $wpUser->user_pass, $wpUser->ID) : false;

    // Laravel DB check with same credentials as .env.
    $mysqli = @new mysqli('127.0.0.1', 'mairie_user', 'Baye1994@', 'mairie_laravel_db', 3306);
    $results['laravel_db_connect_ok'] = ! $mysqli->connect_errno;
    $results['laravel_db_connect_error'] = $mysqli->connect_errno ? $mysqli->connect_error : '';

    $laravelAdminPasswordOk = false;
    $laravelAdminActive = false;
    $laravelAdminEmail = 'admin@mairie.local';

    if (! $mysqli->connect_errno) {
        $stmt = $mysqli->prepare('SELECT password, is_active FROM users WHERE email = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $laravelAdminEmail);
            $stmt->execute();
            $stmt->bind_result($hash, $isActive);
            if ($stmt->fetch()) {
                $laravelAdminActive = ((int) $isActive) === 1;
                $laravelAdminPasswordOk = password_verify('Baye1994@', (string) $hash);
            }
            $stmt->close();
        }
    }

    $results['laravel_admin_active'] = $laravelAdminActive;
    $results['laravel_admin_password_ok'] = $laravelAdminPasswordOk;
    
    echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
    
} catch (Exception $e) {
    $results['error'] = $e->getMessage();
    echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
    exit(1);
}
