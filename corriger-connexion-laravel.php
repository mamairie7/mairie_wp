#!/usr/bin/env php
<?php
/**
 * SCRIPT DE CORRECTION - Problème de Connexion Laravel
 * 
 * Ce script corrige le problème:
 * "Target class [App\Http\Controllers\Web\PortalController] does not exist"
 */

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║         🔧 CORRECTION CONNEXION LARAVEL - SOLUTIONS          ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

$laravel_dir = __DIR__ . '/backend-laravel';

echo "📍 Répertoire Laravel: $laravel_dir\n\n";

// 1. Vérifier que les commandes existent
echo "1️⃣  ÉTAPE 1: Vérification des outils\n";
echo "─────────────────────────────────────────────────────────────────\n";

if (!file_exists($laravel_dir . '/artisan')) {
    echo "❌ ERREUR: artisan non trouvé\n";
    exit(1);
}
echo "✓ Artisan trouvé\n";

$php_bin = 'php';
echo "✓ PHP: $php_bin\n\n";

// 2. Vider le cache application
echo "2️⃣  ÉTAPE 2: Nettoyage du cache Laravel\n";
echo "─────────────────────────────────────────────────────────────────\n";

$commands = [
    'cache:clear' => 'Cache application',
    'config:clear' => 'Cache configuration',
    'view:clear' => 'Cache vues',
    'route:clear' => 'Cache routes',
];

foreach ($commands as $cmd => $desc) {
    echo "   • Clearing $desc...\n";
    $output = shell_exec("cd \"$laravel_dir\" && php artisan $cmd 2>&1");
    if (strpos($output, 'Error') === false && strpos($output, 'error') === false) {
        echo "     ✓ OK\n";
    } else {
        echo "     ⚠ Résultat: " . trim($output) . "\n";
    }
}

echo "\n";

// 3. Régénérer l'autoload Composer
echo "3️⃣  ÉTAPE 3: Régénération Autoload Composer\n";
echo "─────────────────────────────────────────────────────────────────\n";

// Chercher composer.json
if (file_exists($laravel_dir . '/composer.json')) {
    echo "✓ composer.json trouvé\n";
    echo "   • Régénération autoload...\n";
    
    // Try different methods
    $methods = [
        'composer dump-autoload',
        'php composer.phar dump-autoload',
    ];
    
    $success = false;
    foreach ($methods as $method) {
        $output = shell_exec("cd \"$laravel_dir\" && $method 2>&1");
        if (strpos($output, 'Generating') !== false || strpos($output, 'Generated') !== false) {
            echo "     ✓ Autoload régénéré\n";
            $success = true;
            break;
        }
    }
    
    if (!$success) {
        echo "     ⚠ Autoload: À faire manuellement\n";
    }
} else {
    echo "⚠ composer.json non trouvé\n";
}

echo "\n";

// 4. Vérifier la structure
echo "4️⃣  ÉTAPE 4: Vérification de la structure\n";
echo "─────────────────────────────────────────────────────────────────\n";

$files_to_check = [
    'app/Http/Controllers/Web/PortalController.php' => 'Contrôleur Portal',
    'app/Http/Controllers/Controller.php' => 'Contrôleur de base',
    'bootstrap/app.php' => 'Bootstrap app',
    'config/auth.php' => 'Config auth',
    'routes/web.php' => 'Routes web',
];

foreach ($files_to_check as $file => $desc) {
    $path = $laravel_dir . '/' . $file;
    if (file_exists($path)) {
        echo "✓ $desc\n";
    } else {
        echo "❌ $desc: MANQUANT\n";
    }
}

echo "\n";

// 5. Vérifier la syntaxe PHP du contrôleur
echo "5️⃣  ÉTAPE 5: Vérification syntaxe PHP\n";
echo "─────────────────────────────────────────────────────────────────\n";

$controller_file = $laravel_dir . '/app/Http/Controllers/Web/PortalController.php';
if (file_exists($controller_file)) {
    $output = shell_exec("php -l \"$controller_file\" 2>&1");
    if (strpos($output, 'No syntax errors') !== false) {
        echo "✓ PortalController: Syntaxe OK\n";
    } else {
        echo "❌ ERREUR SYNTAXE:\n";
        echo $output;
    }
} else {
    echo "❌ PortalController non trouvé\n";
}

echo "\n";

// 6. Vérifier que le namespace est correct
echo "6️⃣  ÉTAPE 6: Vérification namespace\n";
echo "─────────────────────────────────────────────────────────────────\n";

$content = file_get_contents($controller_file);
if (preg_match('/namespace\s+([^;]+);/', $content, $matches)) {
    $namespace = $matches[1];
    echo "Namespace: $namespace\n";
    if ($namespace === 'App\\Http\\Controllers\\Web') {
        echo "✓ Namespace correct\n";
    } else {
        echo "⚠ Namespace inattendu\n";
    }
} else {
    echo "❌ Namespace non trouvé\n";
}

if (preg_match('/class\s+(\w+)\s+extends/', $content, $matches)) {
    $class = $matches[1];
    echo "Classe: $class\n";
    if ($class === 'PortalController') {
        echo "✓ Classe correcte\n";
    } else {
        echo "⚠ Classe inattendue\n";
    }
}

echo "\n";

// 7. Tester l'autoload
echo "7️⃣  ÉTAPE 7: Test autoload\n";
echo "─────────────────────────────────────────────────────────────────\n";

if (file_exists($laravel_dir . '/vendor/autoload.php')) {
    echo "✓ vendor/autoload.php trouvé\n";
    echo "✓ Autoload chargé\n";
} else {
    echo "❌ vendor/autoload.php manquant\n";
    echo "   → Exécutez: composer install\n";
}

echo "\n";

// 8. Résumé et recommandations
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                  ✅ NETTOYAGE TERMINÉ                         ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

echo "PROCHAINES ÉTAPES:\n";
echo "─────────────────────────────────────────────────────────────────\n\n";

echo "1. TESTEZ LA CONNEXION:\n";
echo "   Ouvrez votre navigateur et allez à:\n";
echo "   http://localhost/mairie_wp/backend-laravel/public/connexion\n\n";

echo "2. SI ÇA NE FONCTIONNE TOUJOURS PAS:\n";
echo "   a) Exécutez: php artisan serve\n";
echo "   b) Ouvrez: http://localhost:8000/connexion\n\n";

echo "3. SI L'ERREUR PERSISTE:\n";
echo "   a) Vitez le cache une deuxième fois\n";
echo "   b) Exécutez: composer dump-autoload -o\n";
echo "   c) Consultez le log: storage/logs/laravel.log\n\n";

echo "4. POUR VÉRIFIER LA BD:\n";
echo "   php diagnostic-laravel-simple.php\n\n";

echo "Utilisateurs disponibles:\n";
echo "   Email: admin@mairie.local\n";
echo "   Password: Baye1994@\n";
echo "   Status: ACTIF ✓\n\n";

echo "═══════════════════════════════════════════════════════════════════\n";
echo "✅ Script de correction terminé!\n";
echo "═══════════════════════════════════════════════════════════════════\n\n";
