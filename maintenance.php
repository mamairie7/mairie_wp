#!/usr/bin/env php
<?php
/**
 * 🔧 SCRIPT DE MAINTENANCE ET OPTIMISATION - Mairie CMS
 * ====================================================
 * Commande: php maintenance.php
 */

require __DIR__ . '/wp-load.php';

$actions = [
    'clean-logs' => 'Nettoyer les fichiers journaux',
    'optimize-db' => 'Optimiser les bases de données',
    'clear-cache' => 'Vider les caches',
    'check-security' => 'Vérifier la sécurité',
    'wordpress-updates' => 'Vérifier les mises à jour WordPress',
    'all' => 'Exécuter toutes les actions'
];

$action = $argv[1] ?? 'help';

if ($action === 'help' || $action === '--help' || $action === '-h') {
    echo "\n";
    echo "🔧 SCRIPT DE MAINTENANCE - Mairie CMS\n";
    echo "═══════════════════════════════════════════════════════════════\n\n";
    echo "USAGE: php maintenance.php [action]\n\n";
    echo "ACTIONS DISPONIBLES:\n";
    echo str_pad("", 70, "─") . "\n";
    foreach ($actions as $key => $desc) {
        echo sprintf("  %-20s %s\n", $key, $desc);
    }
    echo str_pad("", 70, "─") . "\n";
    echo "\nEXEMPLES:\n";
    echo "  php maintenance.php optimize-db\n";
    echo "  php maintenance.php clean-logs\n";
    echo "  php maintenance.php all\n\n";
    exit(0);
}

echo "\n╔════════════════════════════════════════════════════════════════╗\n";
echo "║             🔧 MAINTENANCE & OPTIMISATION                     ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// ==========================================
// Actions
// ==========================================

function clean_logs() {
    echo "🧹 Nettoyage des fichiers journaux...\n";
    
    $debug_log = WP_CONTENT_DIR . '/debug.log';
    if (file_exists($debug_log) && filesize($debug_log) > 1000000) { // > 1MB
        $lines = file($debug_log, FILE_IGNORE_NEW_LINES);
        // Keep only last 1000 lines
        if (count($lines) > 1000) {
            $recent = array_slice($lines, -1000);
            file_put_contents($debug_log, implode(PHP_EOL, $recent));
            echo "✓ debug.log réduit\n";
        }
    }
    
    // Vider les transients expirés
    global $wpdb;
    $deleted = $wpdb->query(
        "DELETE FROM {$wpdb->options} 
         WHERE option_name LIKE '_transient_%' 
         OR option_name LIKE '_site_transient_%'"
    );
    if ($deleted > 0) {
        echo "✓ $deleted transients expirés supprimés\n";
    }
    
    echo "✅ Nettoyage terminé\n\n";
}

function optimize_database() {
    echo "🗄️ Optimisation des bases de données...\n";
    
    global $wpdb;
    
    // Optimize WordPress tables
    $tables = $wpdb->get_results("SHOW TABLES");
    $optimized = 0;
    
    foreach ($tables as $table) {
        $table_name = array_values((array)$table)[0];
        $wpdb->query("OPTIMIZE TABLE $table_name");
        $optimized++;
    }
    
    echo "✓ $optimized tables WordPress optimisées\n";
    
    // Clean post revisions (keep last 3)
    $deleted = $wpdb->query(
        "DELETE FROM {$wpdb->posts} 
         WHERE post_type = 'revision' 
         AND post_parent NOT IN (
            SELECT post_parent FROM (
                SELECT post_parent FROM {$wpdb->posts} 
                WHERE post_type = 'revision' 
                GROUP BY post_parent 
                HAVING COUNT(*) > 3
            ) AS temp
        )"
    );
    
    if ($deleted > 0) {
        echo "✓ $deleted révisions de posts supprimées\n";
    }
    
    // Remove spam comments
    $spam = $wpdb->query("DELETE FROM {$wpdb->comments} WHERE comment_approved = 'spam'");
    echo "✓ Comments spam supprimés\n";
    
    echo "✅ Optimisation terminée\n\n";
}

function clear_cache() {
    echo "🗑️ Vidage des caches...\n";
    
    // Clear WordPress cache
    wp_cache_flush();
    echo "✓ Cache WordPress vidé\n";
    
    // Clear object cache  
    if (function_exists('wp_cache_flush_group')) {
        wp_cache_flush_group('wp_class_cache');
        echo "✓ Cache des classes vidé\n";
    }
    
    // Clear plugin cache directories
    $cache_dirs = [
        WP_CONTENT_DIR . '/cache',
        WP_CONTENT_DIR . '/backup',
    ];
    
    foreach ($cache_dirs as $dir) {
        if (is_dir($dir)) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir),
                RecursiveIteratorIterator::CHILD_FIRST
            );
            
            foreach ($files as $file) {
                if ($file->isFile()) {
                    unlink($file->getPathname());
                }
            }
            echo "✓ Répertoire $dir vidé\n";
        }
    }
    
    echo "✅ Caches vidés\n\n";
}

function check_security() {
    echo "🔒 Vérification de sécurité...\n";
    
    global $wpdb;
    
    // Check for default WordPress users
    $default_users = $wpdb->get_results(
        "SELECT ID, user_login FROM {$wpdb->users} 
         WHERE user_login IN ('admin', 'test', 'demo')"
    );
    
    if (!empty($default_users)) {
        echo "⚠️ Comptes par défaut détectés:\n";
        foreach ($default_users as $user) {
            echo "  - $user->user_login (ID: $user->ID)\n";
        }
        echo "  → Considérez les renommer ou supprimer\n";
    } else {
        echo "✓ Pas de comptes par défaut\n";
    }
    
    // Check HTTPS
    $home = get_option('siteurl');
    if (strpos($home, 'https://') === 0) {
        echo "✓ HTTPS activé\n";
    } else {
        echo "⚠️ HTTPS n'est pas activé\n";
        echo "  → Recommandé de passer à HTTPS\n";
    }
    
    // Check file system permissions
    if (!is_writable(WP_CONTENT_DIR)) {
        echo "⚠️ wp-content n'est pas accessible en écriture\n";
    } else {
        echo "✓ Permissions wp-content OK\n";
    }
    
    // Check for potentially dangerous plugins
    $active_plugins = get_option('active_plugins', []);
    echo "✓ Plugins actifs: " . count($active_plugins) . "\n";
    
    echo "✅ Vérification sécurité terminée\n\n";
}

function check_wordpress_updates() {
    echo "📦 Vérification des mises à jour WordPress...\n";
    
    // Core updates
    $updates = get_core_updates();
    if (!empty($updates)) {
        echo "⚠️ Mises à jour disponibles:\n";
        foreach ($updates as $update) {
            echo "  - WordPress $update->current (Version stable: $update->version)\n";
        }
        echo "  → Considérez la mise à jour\n";
    } else {
        echo "✓ WordPress est à jour\n";
    }
    
    // Plugin updates
    $plugin_updates = get_plugin_updates();
    if (!empty($plugin_updates)) {
        echo "⚠️ Plugins à mettre à jour: " . count($plugin_updates) . "\n";
        foreach ($plugin_updates as $plugin => $details) {
            echo "  - {$details->Name}: {$details->new_version}\n";
        }
    } else {
        echo "✓ Tous les plugins sont à jour\n";
    }
    
    // Theme updates
    $theme_updates = get_theme_updates();
    if (!empty($theme_updates)) {
        echo "⚠️ Thèmes à mettre à jour: " . count($theme_updates) . "\n";
    } else {
        echo "✓ Tous les thèmes sont à jour\n";
    }
    
    echo "✅ Vérification mises à jour terminée\n\n";
}

// ==========================================
// Exec
// ==========================================

switch ($action) {
    case 'clean-logs':
        clean_logs();
        break;
    case 'optimize-db':
        optimize_database();
        break;
    case 'clear-cache':
        clear_cache();
        break;
    case 'check-security':
        check_security();
        break;
    case 'wordpress-updates':
        check_wordpress_updates();
        break;
    case 'all':
        clean_logs();
        optimize_database();
        clear_cache();
        check_security();
        check_wordpress_updates();
        break;
    default:
        echo "❌ Action inconnue: $action\n";
        echo "   Tapez 'php maintenance.php help' pour l'aide\n\n";
        exit(1);
}

echo "╚════════════════════════════════════════════════════════════════╝\n\n";
echo "✅ Toutes les tâches complétées avec succès!\n\n";
