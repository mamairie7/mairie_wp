<?php
/**
 * Diagnostic Connexion Laravel - Simple
 * Vérifie uniquement la BD sans charger Laravel
 */

header('Content-Type: text/plain; charset=utf-8');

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
$column_data = [];

while ($col = $columns->fetch_assoc()) {
    $column_data[] = $col;
}

echo "Colonnes trouvées: " . count($column_data) . "\n";
foreach ($column_data as $col) {
    echo "  • {$col['Field']} ({$col['Type']})\n";
}

// 4. Vérifier les utilisateurs
echo "\n4️⃣ UTILISATEURS DANS LA BD\n";
echo "─────────────────────────────────────────────────────────────────\n";

$users = $mysqli->query("SELECT id, email, is_active, created_at FROM users");
if ($users->num_rows === 0) {
    echo "⚠️ AVERTISSEMENT: AUCUN UTILISATEUR DANS LA BD!\n";
    echo "   → Vous DEVEZ créer un utilisateur pour pouvoir vous connecter\n\n";
    
    // Proposer une création d'utilisateur
    echo "SOLUTION: Créer un utilisateur\n";
    echo "──────────────────────────────────────────\n";
    echo "1. Ouvrez un terminal dans: backend-laravel/\n";
    echo "2. Exécutez une de ces commandes:\n\n";
    echo "   Option A - Avec artisan:\n";
    echo "   php artisan tinker\n";
    echo "   > \\App\\Models\\User::create([\n";
    echo "   >   'email' => 'admin@mairie.local',\n";
    echo "   >   'password' => Hash::make('Baye1994@'),\n";
    echo "   >   'is_active' => true,\n";
    echo "   > ])\n";
    echo "   > exit\n\n";
    echo "   Option B - Avec MySQL:\n";
    echo "   mysql -u mairie_user -p mairie_laravel_db\n";
    echo "   > INSERT INTO users (email, password, is_active, created_at, updated_at)\n";
    echo "   > VALUES ('admin@mairie.local', '\$2y\$12\$...', 1, NOW(), NOW());\n\n";
    
} else {
    echo "✓ Utilisateurs trouvés: " . $users->num_rows . "\n\n";
    while ($user = $users->fetch_assoc()) {
        $active_text = $user['is_active'] ? '✓ ACTIF' : '❌ INACTIF';
        echo "  • Email: {$user['email']}\n";
        echo "    ID: {$user['id']}\n";
        echo "    Statut: $active_text\n";
        echo "    Créé: {$user['created_at']}\n\n";
    }
}

// 5. Test password pour admin@mairie.local
echo "\n5️⃣ TEST CREDENTIALS\n";
echo "─────────────────────────────────────────────────────────────────\n";

$stmt = $mysqli->prepare("SELECT id, email, password, is_active FROM users WHERE email = ?");
$email = 'admin@mairie.local';
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ Utilisateur 'admin@mairie.local' NON TROUVÉ\n";
} else {
    $user = $result->fetch_assoc();
    echo "✓ Utilisateur trouvé: {$user['email']}\n";
    echo "  Actif: " . ($user['is_active'] ? 'OUI ✓' : 'NON ❌') . "\n";
    
    // Test du password
    $password = 'Baye1994@';
    if (password_verify($password, $user['password'])) {
        echo "  Password: CORRECT ✓\n";
        echo "\n✅ LES CREDENTIALS SONT OK!\n";
    } else {
        echo "  Password: INCORRECT ❌\n";
        echo "  → Le mot de passe ne correspond pas au hash stocké\n";
        echo "  → Vous devez le réinitialiser\n";
    }
}

// 6. Vérifier les fichiers de configuration
echo "\n6️⃣ VÉRIFICATION FICHIERS\n";
echo "─────────────────────────────────────────────────────────────────\n";

$files_to_check = [
    'backend-laravel/.env' => 'Configuration',
    'backend-laravel/app/Models/User.php' => 'Modèle User',
    'backend-laravel/bootstrap/app.php' => 'Bootstrap',
    'backend-laravel/config/auth.php' => 'Config Auth',
];

$app_dir = __DIR__ . '/..';
foreach ($files_to_check as $file => $desc) {
    $path = $app_dir . '/' . $file;
    if (file_exists($path)) {
        echo "✓ $desc: Present\n";
    } else {
        echo "❌ $desc: MANQUANT ($file)\n";
    }
}

// 7. Vérifier les logs Laravel
echo "\n7️⃣ FICHIERS LOGS\n";
echo "─────────────────────────────────────────────────────────────────\n";

$log_file = __DIR__ . '/backend-laravel/storage/logs/laravel.log';
if (file_exists($log_file)) {
    $size = filesize($log_file);
    $lines = count(file($log_file));
    echo "✓ Log Laravel: " . number_format($size, 0, ',', ' ') . " bytes ($lines lignes)\n";
    
    // Afficher les erreurs récentes
    echo "\n  Dernières entrées du log:\n";
    $log_lines = array_reverse(file($log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
    $count = 0;
    foreach ($log_lines as $line) {
        if ($count >= 10) break;
        $display = strlen($line) > 100 ? substr($line, 0, 100) . '...' : $line;
        echo "  → " . htmlspecialchars($display) . "\n";
        $count++;
    }
} else {
    echo "ℹ️  Pas de log Laravel (normal si aucune requête testée)\n";
}

// 8. Résumé
echo "\n╔════════════════════════════════════════════════════════════════╗\n";
echo "║            📋 RÉSUMÉ & PROCHAINES ÉTAPES                     ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

$issues = [];

// Vérifier les utilisateurs
$count_result = $mysqli->query("SELECT COUNT(*) as cnt FROM users");
$count_row = $count_result->fetch_assoc();
if ($count_row['cnt'] === 0) {
    $issues[] = "CRITIQUE: Aucun utilisateur - créez un utilisateur d'abord";
}

// Vérifier les utilisateurs inactifs
$inactive = $mysqli->query("SELECT COUNT(*) as cnt FROM users WHERE is_active = 0");
$inactive_row = $inactive->fetch_assoc();
if ($inactive_row['cnt'] > 0) {
    $issues[] = "AVERTISSEMENT: " . $inactive_row['cnt'] . " utilisateur(s) inactif(s)";
}

if (empty($issues)) {
    echo "✅ TOUT SEMBLE OK!\n\n";
    echo "Si vous ne pouvez toujours pas vous connecter:\n";
    echo "1. Vérifiez l'URL d'accès à Laravel (endpoint API)\n";
    echo "2. Vérifiez les routes dans: backend-laravel/routes/\n";
    echo "3. Consultez le log: backend-laravel/storage/logs/laravel.log\n";
    echo "4. Essayez: php artisan serve (pour tester localhost)\n";
} else {
    echo "PROBLÈMES DÉTECTÉS:\n";
    foreach ($issues as $issue) {
        echo "  → $issue\n";
    }
}

echo "\n";

$mysqli->close();
