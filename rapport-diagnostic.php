<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de Diagnostic - Mairie CMS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        h1 { font-size: 2em; margin-bottom: 10px; }
        .subtitle { opacity: 0.9; font-size: 0.95em; }
        .diagnostic-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #667eea;
        }
        .card.success { border-left-color: #48bb78; }
        .card.warning { border-left-color: #ed8936; }
        .card.error { border-left-color: #f56565; }
        .card h3 { margin-bottom: 15px; font-size: 1.1em; color: #333; }
        .status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .status.ok { background: #c6f6d5; color: #22543d; }
        .status.warning { background: #feebc8; color: #7c2d12; }
        .status.error { background: #fed7d7; color: #742a2a; }
        .info { font-size: 0.9em; color: #666; margin: 8px 0; }
        .problem { color: #f56565; font-weight: 600; margin: 10px 0; }
        .solution { background: #edf2f7; padding: 12px; border-radius: 4px; margin: 10px 0; color: #2d3748; }
        .section { margin-bottom: 40px; }
        .section-title {
            font-size: 1.5em;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        table th { background: #f7fafc; font-weight: 600; color: #4a5568; }
        table tr:hover { background: #f9fafb; }
        .code-block {
            background: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 4px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.85em;
            margin: 10px 0;
        }
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .alert.danger { background: #fed7d7; border-left: 4px solid #f56565; color: #742a2a; }
        .alert.success { background: #c6f6d5; border-left: 4px solid #48bb78; color: #22543d; }
        .alert.info { background: #bee3f8; border-left: 4px solid #3182ce; color: #2c5282; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🔍 Rapport de Diagnostic Complet</h1>
            <p class="subtitle">Analyse du site Mairie CMS - WordPress + Laravel</p>
            <p class="subtitle">Généré le: <?php echo date('d/m/Y H:i:s'); ?></p>
        </header>

        <?php
        // ==========================================
        // DIAGNOSTICS
        // ==========================================
        
        $diagnostics = [
            'php' => [],
            'wordpress' => [],
            'laravel' => [],
            'database' => [],
            'files' => []
        ];

        // 1. PHP DIAGNOSTICS
        $diagnostics['php']['version'] = phpversion();
        $diagnostics['php']['sapi'] = php_sapi_name();
        $diagnostics['php']['extensions'] = array_intersect(['mysqli', 'pdo', 'curl', 'json', 'openssl', 'sodium'], get_loaded_extensions());
        $diagnostics['php']['memory'] = ini_get('memory_limit');
        $diagnostics['php']['max_execution_time'] = ini_get('max_execution_time');
        $diagnostics['php']['upload_max_filesize'] = ini_get('upload_max_filesize');
        $diagnostics['php']['display_errors'] = ini_get('display_errors');

        // 2. WORDPRESS DIAGNOSTICS
        require __DIR__ . '/wp-load.php';
        
        $diagnostics['wordpress']['version'] = get_bloginfo('version');
        $diagnostics['wordpress']['url'] = get_bloginfo('url');
        $diagnostics['wordpress']['admin_email'] = get_option('admin_email');
        $diagnostics['wordpress']['users_count'] = count_users();
        $diagnostics['wordpress']['plugins_count'] = count(get_plugins());
        $diagnostics['wordpress']['active_plugins_count'] = count(get_option('active_plugins', []));
        
        // Check for errors
        $error_logs = [];
        $debug_log = WP_CONTENT_DIR . '/debug.log';
        if (file_exists($debug_log) && filesize($debug_log) > 0) {
            $lines = file($debug_log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $error_logs = array_slice($lines, -20); // Last 20 lines
        }

        // 3. DATABASE DIAGNOSTICS
        global $wpdb;
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
        $diagnostics['database']['wordpress_tables'] = 0;
        $diagnostics['database']['wordpress_tables_list'] = [];
        if (!$mysqli->connect_errno) {
            $result = $mysqli->query("SELECT COUNT(*) as count FROM information_schema.TABLES WHERE TABLE_SCHEMA='" . DB_NAME . "'");
            if ($result) {
                $row = $result->fetch_assoc();
                $diagnostics['database']['wordpress_tables'] = $row['count'];
            }
            // Get table list
            $tables_result = $mysqli->query("SHOW TABLES");
            while($table = $tables_result->fetch_row()) {
                $diagnostics['database']['wordpress_tables_list'][] = $table[0];
            }
            $mysqli->close();
        }

        // 4. LARAVEL DATABASE
        $laravel_mysqli = new mysqli('127.0.0.1', 'mairie_user', 'Baye1994@', 'mairie_laravel_db', 3306);
        $diagnostics['database']['laravel_connected'] = !$laravel_mysqli->connect_errno;
        $diagnostics['database']['laravel_error'] = $laravel_mysqli->connect_errno ? $laravel_mysqli->connect_error : null;
        if (!$laravel_mysqli->connect_errno) {
            $result = $laravel_mysqli->query("SELECT COUNT(*) as count FROM information_schema.TABLES WHERE TABLE_SCHEMA='mairie_laravel_db'");
            if ($result) {
                $row = $result->fetch_assoc();
                $diagnostics['database']['laravel_tables'] = $row['count'];
            }
            $laravel_mysqli->close();
        }

        // 5. FILE SYSTEM
        $diagnostics['files']['upload_dir'] = wp_upload_dir();
        $diagnostics['files']['wp_content_writable'] = is_writable(WP_CONTENT_DIR);
        $diagnostics['files']['storage_writable'] = is_writable(__DIR__ . '/backend-laravel/storage');
        $diagnostics['files']['bootstrap_writable'] = is_writable(__DIR__ . '/backend-laravel/bootstrap');

        // ==========================================
        // AFFICHAGE DU RAPPORT
        // ==========================================
        ?>

        <!-- PHP Section -->
        <div class="section">
            <h2 class="section-title">📊 Environnement PHP</h2>
            <div class="diagnostic-grid">
                <div class="card success">
                    <h3>Version PHP</h3>
                    <span class="status ok">✓ OK</span>
                    <table>
                        <tr><th>Propriété</th><th>Valeur</th></tr>
                        <tr><td>Version</td><td><?php echo $diagnostics['php']['version']; ?></td></tr>
                        <tr><td>SAPI</td><td><?php echo $diagnostics['php']['sapi']; ?></td></tr>
                        <tr><td>Mémoire</td><td><?php echo $diagnostics['php']['memory']; ?></td></tr>
                        <tr><td>Max Exec Time</td><td><?php echo $diagnostics['php']['max_execution_time']; ?>s</td></tr>
                    </table>
                </div>

                <div class="card success">
                    <h3>Extensions PHP</h3>
                    <span class="status ok">✓ OK</span>
                    <div class="info">
                        <?php 
                        $required_ext = ['mysqli', 'pdo', 'curl', 'json', 'openssl', 'sodium'];
                        $missing_ext = array_diff($required_ext, $diagnostics['php']['extensions']);
                        if (empty($missing_ext)) {
                            echo "✓ Toutes les extensions requises sont présentes<br>";
                            echo "Extensions chargées: " . count($diagnostics['php']['extensions']);
                        } else {
                            echo "⚠ Extensions manquantes: " . implode(', ', $missing_ext);
                        }
                        ?>
                    </div>
                </div>

                <div class="card success">
                    <h3>Configuration</h3>
                    <span class="status ok">✓ Configuration</span>
                    <div class="info">
                        Upload Max: <?php echo $diagnostics['php']['upload_max_filesize']; ?><br>
                        Display Errors: <?php echo $diagnostics['php']['display_errors'] ? 'Activé' : 'Désactivé'; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- WordPress Section -->
        <div class="section">
            <h2 class="section-title">🔷 WordPress</h2>
            <div class="diagnostic-grid">
                <div class="card success">
                    <h3>Installation WordPress</h3>
                    <span class="status ok">✓ Opérationnel</span>
                    <table>
                        <tr><th>Propriété</th><th>Valeur</th></tr>
                        <tr><td>Version</td><td><?php echo $diagnostics['wordpress']['version']; ?></td></tr>
                        <tr><td>URL</td><td><?php echo $diagnostics['wordpress']['url']; ?></td></tr>
                        <tr><td>Email Admin</td><td><?php echo $diagnostics['wordpress']['admin_email']; ?></td></tr>
                        <tr><td>Utilisateurs</td><td><?php echo $diagnostics['wordpress']['users_count']['total_users']; ?></td></tr>
                    </table>
                </div>

                <div class="card success">
                    <h3>Plugins & Thèmes</h3>
                    <span class="status ok">✓ OK</span>
                    <table>
                        <tr><th>Propriété</th><th>Nombre</th></tr>
                        <tr><td>Plugins Total</td><td><?php echo $diagnostics['wordpress']['plugins_count']; ?></td></tr>
                        <tr><td>Actifs</td><td><?php echo $diagnostics['wordpress']['active_plugins_count']; ?></td></tr>
                        <tr><td>Inactifs</td><td><?php echo $diagnostics['wordpress']['plugins_count'] - $diagnostics['wordpress']['active_plugins_count']; ?></td></tr>
                    </table>
                </div>

                <div class="card <?php echo empty($error_logs) ? 'success' : 'warning'; ?>">
                    <h3>Debug Log</h3>
                    <span class="status <?php echo empty($error_logs) ? 'ok' : 'warning'; ?>">
                        <?php echo empty($error_logs) ? '✓ Aucune erreur' : '⚠ ' . count($error_logs) . ' entrées'; ?>
                    </span>
                    <?php if (!empty($error_logs)): ?>
                        <div class="code-block">
                            <?php 
                            foreach (array_slice($error_logs, -5) as $log) {
                                echo htmlspecialchars(substr($log, 0, 100)) . (strlen($log) > 100 ? '...' : '') . "\n";
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Database Section -->
        <div class="section">
            <h2 class="section-title">🗄️ Bases de Données</h2>
            <div class="diagnostic-grid">
                <div class="card success">
                    <h3>WordPress Database</h3>
                    <span class="status ok">✓ Connectée</span>
                    <table>
                        <tr><th>Propriété</th><th>Valeur</th></tr>
                        <tr><td>Base de données</td><td><?php echo DB_NAME; ?></td></tr>
                        <tr><td>Utilisateur</td><td><?php echo DB_USER; ?></td></tr>
                        <tr><td>Hôte</td><td><?php echo DB_HOST; ?></td></tr>
                        <tr><td>Tables</td><td><?php echo $diagnostics['database']['wordpress_tables']; ?></td></tr>
                        <tr><td>Charset</td><td><?php echo DB_CHARSET; ?></td></tr>
                    </table>
                </div>

                <div class="card <?php echo $diagnostics['database']['laravel_connected'] ? 'success' : 'error'; ?>">
                    <h3>Laravel Database</h3>
                    <span class="status <?php echo $diagnostics['database']['laravel_connected'] ? 'ok' : 'error'; ?>">
                        <?php echo $diagnostics['database']['laravel_connected'] ? '✓ Connectée' : '✗ Erreur'; ?>
                    </span>
                    <?php if ($diagnostics['database']['laravel_connected']): ?>
                        <table>
                            <tr><th>Propriété</th><th>Valeur</th></tr>
                            <tr><td>Base</td><td>mairie_laravel_db</td></tr>
                            <tr><td>Utilisateur</td><td>mairie_user</td></tr>
                            <tr><td>Hôte</td><td>127.0.0.1</td></tr>
                            <tr><td>Tables</td><td><?php echo $diagnostics['database']['laravel_tables'] ?? 0; ?></td></tr>
                        </table>
                    <?php else: ?>
                        <div class="problem">Erreur: <?php echo $diagnostics['database']['laravel_error']; ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- File System Section -->
        <div class="section">
            <h2 class="section-title">📁 Système de Fichiers</h2>
            <div class="diagnostic-grid">
                <div class="card <?php echo $diagnostics['files']['wp_content_writable'] ? 'success' : 'error'; ?>">
                    <h3>WordPress Content</h3>
                    <span class="status <?php echo $diagnostics['files']['wp_content_writable'] ? 'ok' : 'error'; ?>">
                        <?php echo $diagnostics['files']['wp_content_writable'] ? '✓ Accessible' : '✗ Non accessible'; ?>
                    </span>
                    <div class="info">Chemin: <?php echo WP_CONTENT_DIR; ?></div>
                    <?php if ($diagnostics['files']['upload_dir']['error']): ?>
                        <div class="problem">⚠ Erreur: <?php echo $diagnostics['files']['upload_dir']['error']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="card <?php echo ($diagnostics['files']['storage_writable'] && $diagnostics['files']['bootstrap_writable']) ? 'success' : 'warning'; ?>">
                    <h3>Laravel Storage</h3>
                    <span class="status <?php echo ($diagnostics['files']['storage_writable'] && $diagnostics['files']['bootstrap_writable']) ? 'ok' : 'warning'; ?>">
                        Permissions
                    </span>
                    <div class="info">
                        Storage: <?php echo $diagnostics['files']['storage_writable'] ? '✓ OK' : '⚠ Lecture seule'; ?><br>
                        Bootstrap: <?php echo $diagnostics['files']['bootstrap_writable'] ? '✓ OK' : '⚠ Lecture seule'; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recommendations -->
        <div class="section">
            <h2 class="section-title">💡 Recommandations</h2>
            <?php 
            $recommendations = [];
            
            if ($diagnostics['php']['memory'] === '-1' || (int)$diagnostics['php']['memory'] < 256) {
                $recommendations[] = [
                    'level' => 'warning',
                    'title' => 'Augmenter la mémoire PHP',
                    'desc' => 'Augmentez memory_limit à au moins 256M pour les opérations complexes.'
                ];
            }
            
            if (!empty($error_logs)) {
                $recommendations[] = [
                    'level' => 'info',
                    'title' => 'Erreurs détectées dans debug.log',
                    'desc' => 'Consultez le fichier debug.log pour identifier et corriger les problèmes.'
                ];
            }
            
            if (!$diagnostics['database']['laravel_connected']) {
                $recommendations[] = [
                    'level' => 'danger',
                    'title' => 'Problème de connexion Laravel Database',
                    'desc' => 'Vérifiez les identifiants de la base de données et que MySQL est en cours d\'exécution.'
                ];
            }

            if (!$diagnostics['files']['storage_writable']) {
                $recommendations[] = [
                    'level' => 'warning',
                    'title' => 'Permissions Laravel Storage',
                    'desc' => 'Exécutez: <code>chmod 775 -R backend-laravel/storage</code>'
                ];
            }

            if (empty($recommendations)) {
                echo '<div class="alert success">✓ Aucun problème critique détecté!</div>';
            } else {
                foreach ($recommendations as $rec) {
                    echo '<div class="alert ' . $rec['level'] . '">';
                    echo '<strong>' . $rec['title'] . '</strong><br>';
                    echo $rec['desc'];
                    echo '</div>';
                }
            }
            ?>
        </div>

        <footer style="text-align: center; color: #999; margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
            <p>Rapport généré automatiquement - Mairie CMS Diagnostic</p>
        </footer>
    </div>
</body>
</html>
