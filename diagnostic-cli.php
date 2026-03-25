<?php
// ==========================================
// DIAGNOSTIC COMPLET - VERSION CLI
// ==========================================

require __DIR__ . '/wp-load.php';

$issues = [];
$fixes = [];
$warnings = [];
$successes = [];

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║     🔍 DIAGNOSTIC COMPLET - MAIRIE CMS (WordPress + Laravel)  ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// ==========================================
// 1. PHP CHECK
// ==========================================
echo "📊 ENVIRONNEMENT PHP\n";
echo "─────────────────────────────────────────────────────────────────\n";

echo "✓ Version PHP: " . phpversion() . "\n";
echo "✓ SAPI: " . php_sapi_name() . "\n";
echo "✓ Memory Limit: " . ini_get('memory_limit') . "\n";
echo "✓ Max Execution Time: " . ini_get('max_execution_time') . "s\n";

$required_ext = ['mysqli', 'pdo', 'curl', 'json', 'openssl'];
$loaded = array_intersect($required_ext, get_loaded_extensions());
if (count($loaded) === count($required_ext)) {
    $successes[] = "Extensions PHP requises: OK";
    echo "✓ Extensions: " . implode(', ', $loaded) . "\n";
} else {
    $missing = array_diff($required_ext, $loaded);
    $issues[] = "Extensions manquantes: " . implode(', ', $missing);
    echo "✗ Extensions manquantes: " . implode(', ', $missing) . "\n";
}

echo "\n";

// ==========================================
// 2. WORDPRESS CHECK
// ==========================================
echo "🔷 WORDPRESS\n";
echo "─────────────────────────────────────────────────────────────────\n";

$wp_version = get_bloginfo('version');
$wp_url = get_bloginfo('url');
$admin_email = get_option('admin_email');
$users = count_users();
$plugins = get_plugins();
$active_plugins = get_option('active_plugins', []);

echo "✓ Version: WordPress " . $wp_version . "\n";
echo "✓ URL: " . $wp_url . "\n";
echo "✓ Admin Email: " . $admin_email . "\n";
echo "✓ Utilisateurs: " . $users['total_users'] . "\n";
echo "✓ Plugins: " . count($plugins) . " (dont " . count($active_plugins) . " actifs)\n";

// Check WordPress errors
$debug_log = WP_CONTENT_DIR . '/debug.log';
if (file_exists($debug_log)) {
    $size = filesize($debug_log);
    $lines = count(file($debug_log));
    if ($size > 0) {
        $warnings[] = "Debug log contient " . $lines . " lignes (" . round($size / 1024) . "KB)";
        echo "⚠ Debug log: " . $lines . " lignes\n";
    } else {
        $successes[] = "Debug log: Vide (pas d'erreurs)";
        echo "✓ Debug log: Vide\n";
    }
} else {
    $successes[] = "Debug log: N/A";
    echo "ℹ Debug log: N/A\n";
}

echo "\n";

// ==========================================
// 3. DATABASE CHECK
// ==========================================
echo "🗄️ BASES DE DONNÉES\n";
echo "─────────────────────────────────────────────────────────────────\n";

// WordPress DB
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($mysqli->connect_errno) {
    $issues[] = "Impossible de se connecter à la BD WordPress: " . $mysqli->connect_error;
    echo "✗ WordPress DB: ERREUR - " . $mysqli->connect_error . "\n";
} else {
    $result = $mysqli->query("SELECT COUNT(*) as count FROM information_schema.TABLES WHERE TABLE_SCHEMA='" . DB_NAME . "'");
    $row = $result->fetch_assoc();
    $wp_tables = $row['count'];
    
    $successes[] = "Base de données WordPress accessible";
    echo "✓ WordPress DB: Connectée\n";
    echo "  • Base: " . DB_NAME . "\n";
    echo "  • Utilisateur: " . DB_USER . "\n";
    echo "  • Tables: " . $wp_tables . "\n";
    $mysqli->close();
}

// Laravel DB
$laravel_db = new mysqli('127.0.0.1', 'mairie_user', 'Baye1994@', 'mairie_laravel_db', 3306);
if ($laravel_db->connect_errno) {
    $issues[] = "Impossible de connecter à la BD Laravel: " . $laravel_db->connect_error;
    echo "✗ Laravel DB: ERREUR - " . $laravel_db->connect_error . "\n";
} else {
    $result = $laravel_db->query("SELECT COUNT(*) as count FROM information_schema.TABLES WHERE TABLE_SCHEMA='mairie_laravel_db'");
    $row = $result->fetch_assoc();
    $laravel_tables = $row['count'];
    
    $successes[] = "Base de données Laravel accessible";
    echo "✓ Laravel DB: Connectée\n";
    echo "  • Base: mairie_laravel_db\n";
    echo "  • Utilisateur: mairie_user\n";
    echo "  • Tables: " . $laravel_tables . "\n";
    $laravel_db->close();
}

echo "\n";

// ==========================================
// 4. FILE SYSTEM CHECK
// ==========================================
echo "📁 SYSTÈME DE FICHIERS\n";
echo "─────────────────────────────────────────────────────────────────\n";

$wp_content = WP_CONTENT_DIR;
if (is_writable($wp_content)) {
    $successes[] = "Répertoire wp-content accessible";
    echo "✓ wp-content: Accessible\n";
} else {
    $issues[] = "wp-content n'est pas accessible en écriture";
    $fixes[] = "Vérifiez les permissions du répertoire wp-content";
    echo "✗ wp-content: Non accessible\n";
}

$storage = __DIR__ . '/backend-laravel/storage';
if (is_dir($storage)) {
    if (is_writable($storage)) {
        $successes[] = "Répertoire Laravel storage accessible";
        echo "✓ storage: Accessible\n";
    } else {
        $warnings[] = "Laravel storage n'est pas accessible - chmod 775 recommandé";
        $fixes[] = "Exécutez: chmod 775 -R backend-laravel/storage";
        echo "⚠ storage: Lecture seule\n";
    }
} else {
    echo "ℹ storage: N/A\n";
}

$bootstrap = __DIR__ . '/backend-laravel/bootstrap';
if (is_dir($bootstrap)) {
    if (is_writable($bootstrap)) {
        echo "✓ bootstrap: Accessible\n";
    } else {
        $warnings[] = "Laravel bootstrap n'est pas accessible";
        echo "⚠ bootstrap: Lecture seule\n";
    }
}

echo "\n";

// ==========================================
// 5. SUMMARY
// ==========================================
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                      📋 RÉSUMÉ                                ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

$status = 'OK';
if (!empty($issues)) {
    $status = '⚠️ PROBLÈMES DÉTECTÉS';
}

echo "État général: " . $status . "\n\n";

if (!empty($successes)) {
    echo "✅ SUCCÈS (" . count($successes) . "):\n";
    foreach ($successes as $s) {
        echo "   • " . $s . "\n";
    }
    echo "\n";
}

if (!empty($warnings)) {
    echo "⚠️ AVERTISSEMENTS (" . count($warnings) . "):\n";
    foreach ($warnings as $w) {
        echo "   • " . $w . "\n";
    }
    echo "\n";
}

if (!empty($issues)) {
    echo "❌ PROBLÈMES CRITIQUES (" . count($issues) . "):\n";
    foreach ($issues as $i) {
        echo "   • " . $i . "\n";
    }
    echo "\n";
}

if (!empty($fixes)) {
    echo "🔧 ACTIONS RECOMMANDÉES:\n";
    foreach ($fixes as $f) {
        echo "   • " . $f . "\n";
    }
    echo "\n";
}

echo "╚════════════════════════════════════════════════════════════════╝\n\n";
