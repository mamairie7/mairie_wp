<?php
/**
 * Diagnostic Connexion Laravel
 * Vérifie pourquoi la connexion ne fonctionne pas
 */

require __DIR__ . '/wp-load.php';
require __DIR__ . '/backend-laravel/vendor/autoload.php';

$app = require __DIR__ . '/backend-laravel/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

header('Content-Type: application/json; charset=utf-8');

$diagnostics = [];

echo "════════════════════════════════════════════════════════════════\n";
echo "🔍 DIAGNOSTIC CONNEXION LARAVEL\n";
echo "════════════════════════════════════════════════════════════════\n\n";

// 1. Vérifier la BD
echo "1️⃣ VÉRIFICATION BASE DE DONNÉES\n";
echo "─────────────────────────────────────────────────────────────────\n";

$mysqli = new mysqli('127.0.0.1', 'mairie_user', 'Baye1994@', 'mairie_laravel_db', 3306);
if ($mysqli->connect_errno) {
    echo "❌ ERREUR: Impossible de connecter à la BD\n";
    echo "   Erreur: " . $mysqli->connect_error . "\n\n";
    exit(1);
} else {
    echo "✓ Connexion BD réussie\n";
}

// 2. Vérifier la table users
echo "\n2️⃣ VÉRIFICATION TABLE USERS\n";
echo "─────────────────────────────────────────────────────────────────\n";

$result = $mysqli->query("SHOW TABLES LIKE 'users'");
if ($result && $result->num_rows === 0) {
    echo "❌ ERREUR: La table 'users' n'existe pas!\n";
    echo "   Tables existantes:\n";
    $tables = $mysqli->query("SHOW TABLES");
    while ($row = $tables->fetch_row()) {
        echo "   - " . $row[0] . "\n";
    }
    exit(1);
} else {
    echo "✓ Table 'users' existe\n";
}

// 3. Vérifier les colonnes
echo "\n3️⃣ VÉRIFICATION COLONNES\n";
echo "─────────────────────────────────────────────────────────────────\n";

$columns = $mysqli->query("DESCRIBE users");
$required_columns = ['id', 'email', 'password', 'is_active'];
$found_columns = [];

while ($col = $columns->fetch_assoc()) {
    $found_columns[] = $col['Field'];
}

echo "Colonnes trouvées: " . implode(', ', $found_columns) . "\n";

$missing = array_diff($required_columns, $found_columns);
if (!empty($missing)) {
    echo "⚠️ AVERTISSEMENT: Des colonnes manquent: " . implode(', ', $missing) . "\n";
} else {
    echo "✓ Toutes les colonnes requises présentes\n";
}

// 4. Vérifier les utilisateurs
echo "\n4️⃣ VÉRIFICATION UTILISATEURS\n";
echo "─────────────────────────────────────────────────────────────────\n";

$users = $mysqli->query("SELECT id, email, is_active FROM users");
if ($users->num_rows === 0) {
    echo "⚠️ AVERTISSEMENT: Aucun utilisateur dans la BD!\n";
    echo "   → Vous devez créer un utilisateur\n";
} else {
    echo "✓ Utilisateurs trouvés:\n";
    while ($user = $users->fetch_assoc()) {
        $status = $user['is_active'] ? '✓ Actif' : '⚠ Inactif';
        echo "   - {$user['email']} (ID: {$user['id']}) - $status\n";
    }
}

// 5. Vérifier les credentials
echo "\n5️⃣ TEST CREDENTIALS\n";
echo "─────────────────────────────────────────────────────────────────\n";

$test_email = 'admin@mairie.local';
$test_password = 'Baye1994@';

$stmt = $mysqli->prepare("SELECT id, email, password, is_active FROM users WHERE email = ?");
if (!$stmt) {
    echo "❌ Erreur préparation: " . $mysqli->error . "\n";
} else {
    $stmt->bind_param('s', $test_email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo "❌ Utilisateur '$test_email' non trouvé\n";
        echo "   → Créez un utilisateur avec cet email\n";
    } else {
        $user = $result->fetch_assoc();
        echo "✓ Utilisateur trouvé: {$user['email']}\n";
        echo "  ID: {$user['id']}\n";
        echo "  Actif: " . ($user['is_active'] ? 'OUI' : 'NON') . "\n";
        
        // Vérifier le mot de passe
        if (password_verify($test_password, $user['password'])) {
            echo "✓ Mot de passe correct!\n";
        } else {
            echo "❌ Mot de passe INCORRECT\n";
            echo "   → Le hash du mot de passe ne correspond pas\n";
            echo "   Hash dans BD: " . substr($user['password'], 0, 20) . "...\n";
        }
    }
    $stmt->close();
}

// 6. Vérifier l'état des migrations
echo "\n6️⃣ VÉRIFICATION MIGRATIONS\n";
echo "─────────────────────────────────────────────────────────────────\n";

$migrations = $mysqli->query("SELECT * FROM migrations");
if ($migrations->num_rows === 0) {
    echo "⚠️ AVERTISSEMENT: Aucune migration appliquée\n";
    echo "   → Exécutez: php artisan migrate\n";
} else {
    echo "✓ Migrations appliquées: " . $migrations->num_rows . "\n";
}

// 7. Vérifier les fichiers de config
echo "\n7️⃣ VÉRIFICATION FICHIERS CONFIGURATION\n";
echo "─────────────────────────────────────────────────────────────────\n";

$env_file = __DIR__ . '/backend-laravel/.env';
if (!file_exists($env_file)) {
    echo "❌ ERREUR: Fichier .env manquant!\n";
} else {
    echo "✓ Fichier .env présent\n";
    
    $env_content = file_get_contents($env_file);
    if (strpos($env_content, 'DB_HOST=') === false) {
        echo "❌ Configuration DB manquante dans .env\n";
    } else {
        echo "✓ Configuration DB présente dans .env\n";
    }
}

// 8. Vérifier le fichier de log Laravel
echo "\n8️⃣ VÉRIFICATION FICHIER LOG\n";
echo "─────────────────────────────────────────────────────────────────\n";

$log_file = __DIR__ . '/backend-laravel/storage/logs/laravel.log';
if (!file_exists($log_file)) {
    echo "ℹ️ Pas de log Laravel présent\n";
} else {
    $size = filesize($log_file);
    $lines = count(file($log_file));
    echo "✓ Fichier log: " . number_format($size, 0, ',', ' ') . " bytes ($lines lignes)\n";
    
    // Dernières erreurs
    echo "\nDernières erreurs:\n";
    $log_lines = array_reverse(file($log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
    $error_count = 0;
    foreach ($log_lines as $line) {
        if (strpos(strtoupper($line), 'ERROR') !== false || 
            strpos(strtoupper($line), 'EXCEPTION') !== false) {
            echo "   " . htmlspecialchars(substr($line, 0, 100)) . "\n";
            $error_count++;
            if ($error_count >= 5) break;
        }
    }
}

// 9. Résumé et recommandations
echo "\n╔════════════════════════════════════════════════════════════════╗\n";
echo "║            📋 RÉSUMÉ & RECOMMANDATIONS                        ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

echo "POINTS À VÉRIFIER:\n";
echo "─────────────────────────────────────────────────────────────────\n";

$issues = [];

// Vérifier si la table est vide
$count = $mysqli->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc();
if ($count['cnt'] === 0) {
    $issues[] = "❌ CRITIQUE: Aucun utilisateur dans la BD. Créez un utilisateur.";
}

// Vérifier si l'utilisateur admin existe et est actif
$admin = $mysqli->query("SELECT is_active FROM users WHERE email = 'admin@mairie.local'")->fetch_assoc();
if ($admin && !$admin['is_active']) {
    $issues[] = "⚠️ L'utilisateur admin@mairie.local est INACTIF";
}

// Vérifier les migrations
if ($migrations->num_rows === 0) {
    $issues[] = "⚠️ Aucune migration appliquée - exécutez: php artisan migrate";
}

if (empty($issues)) {
    echo "✅ TOUS LES POINTS SONT OK!\n";
    echo "\nSi vous ne pouvez toujours pas vous connecter:\n";
    echo "1. Vérifiez l'endpoint Laravel (URL de l'API)\n";
    echo "2. Vérifiez les logs Laravel: " . $log_file . "\n";
    echo "3. Vérifiez la configuration auth: backend-laravel/config/auth.php\n";
} else {
    echo "PROBLÈMES DÉTECTÉS:\n";
    foreach ($issues as $issue) {
        echo "  $issue\n";
    }
}

$mysqli->close();

echo "\n";
