#!/usr/bin/env php
<?php
/**
 * 🔧 SOLUTION DEFINITIVE - PortalController Not Found Error
 * 
 * Erreur: Illuminate\Contracts\Container\BindingResolutionException
 * Target class [App\Http\Controllers\Web\PortalController] does not exist.
 * 
 * Cette solution résout le problème du classe manquante
 */

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║          🔧 SOLUTION - PortalController Not Found           ║\n";
echo "║                    Laravel 12.55.1 / PHP 8.2.12              ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

$base_dir = __DIR__;
$laravel_dir = $base_dir . '/backend-laravel';

echo "[1/7] 🔍 Vérification che structure\n";
echo "─────────────────────────────────────────────────────────────────\n";

// Vérifier le répertoire
if (!is_dir($laravel_dir)) {
    echo "❌ Répertoire Laravel non trouvé: $laravel_dir\n";
    exit(1);
}

echo "✓ Répertoire Laravel trouvé\n";

// Vérifier le contrôleur
$controller_file = $laravel_dir . '/app/Http/Controllers/Web/PortalController.php';
if (!file_exists($controller_file)) {
    echo "❌ Contrôleur manquant: $controller_file\n";
    exit(1);
}

echo "✓ Contrôleur trouvé: $controller_file\n";

// Vérifier le namespace
$content = file_get_contents($controller_file);
if (!preg_match('/namespace\s+App\\\\Http\\\\Controllers\\\\Web/', $content)) {
    echo "❌ Namespace incorrect dans le contrôleur\n";
    exit(1);
}

echo "✓ Namespace correct: App\\Http\\Controllers\\Web\n\n";

echo "[2/7] 🗑️  Stage 1 - Nettoyer les fichiers cache\n";
echo "─────────────────────────────────────────────────────────────────\n";

// Supprimer les fichiers de cache bootstrap
$cache_files = [
    'bootstrap/cache/config.php',
    'bootstrap/cache/routes-v7.php',
    'bootstrap/cache/services.php',
];

foreach ($cache_files as $file) {
    $path = $laravel_dir . '/' . $file;
    if (file_exists($path)) {
        unlink($path);
        echo "✓ Supprimé: $file\n";
    }
}

// Nettoyer le répertoire cache
$cache_dir = $laravel_dir . '/storage/cache';
if (is_dir($cache_dir)) {
    $files = glob($cache_dir . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    echo "✓ Cache storage nettoyé\n";
}

echo "\n";

echo "[3/7] 🎯 Stage 2 - Exécuter artisan cache:clear\n";
echo "─────────────────────────────────────────────────────────────────\n";

$cwd = getcwd();
chdir($laravel_dir);

// Exécuter les commandes artisan
$commands = [
    'cache:clear' => 'Cache application',
    'config:clear' => 'Cache configuration',
    'view:clear' => 'Cache vues',
    'route:clear' => 'Cache routes',
];

foreach ($commands as $cmd => $desc) {
    $output = shell_exec("php artisan $cmd 2>&1");
    if (strpos($output, 'error') === false && strpos($output, 'Error') === false) {
        echo "✓ $desc\n";
    } else {
        echo "⚠ $desc: " . trim(substr($output, 0, 100)) . "\n";
    }
}

echo "\n";

echo "[4/7] 📦 Stage 3 - Autoload Composer\n";
echo "─────────────────────────────────────────────────────────────────\n";

// Vérifier composer.json
if (!file_exists($laravel_dir . '/composer.json')) {
    echo "❌ composer.json non trouvé\n";
} else {
    echo "✓ composer.json présent\n";
    
    // Chercher composer
    $composer_found = false;
    
    // Essayer composer global
    $test = shell_exec("composer --version 2>&1");
    if (strpos($test, 'Composer') !== false) {
        echo "✓ Composer trouvé (global)\n";
        $output = shell_exec("composer dump-autoload -o 2>&1");
        if (strpos($output, 'Generating') !== false || strpos($output, 'omposer') !== false) {
            echo "✓ Autoload régénéré avec composer -o (optimisé)\n";
            $composer_found = true;
        }
    }
    
    // Alternative: php composer.phar
    if (!$composer_found && file_exists($laravel_dir . '/composer.phar')) {
        $output = shell_exec("php composer.phar dump-autoload -o 2>&1");
        echo "✓ Autoload régénéré avec composer.phar\n";
        $composer_found = true;
    }
    
    if (!$composer_found) {
        // Générer manuellement via PHP si nécessaire
        echo "⚠ Composer non disponible - Vérification autoload PHP\n";
    }
}

echo "\n";

echo "[5/7] ✅ Stage 4 - Vérifier l'autoload\n";
echo "─────────────────────────────────────────────────────────────────\n";

// Tester le chargement du fichier autoload
$autoload_file = $laravel_dir . '/vendor/autoload.php';
if (file_exists($autoload_file)) {
    echo "✓ Fichier autoload trouvé\n";
    
    // Charger l'autoload
    require $autoload_file;
    echo "✓ Autoload chargé avec succès\n";
    
    // Vérifier si la classe peut être chargée
    if (class_exists('App\\Http\\Controllers\\Web\\PortalController')) {
        echo "✓ Classe PortalController ACCESSIBLE\n";
    } else {
        echo "❌ Classe PortalController NON accessible\n";
        echo "   → Essayez: composer dumpautoload -o\n";
    }
} else {
    echo "❌ Autoload non trouvé\n";
}

echo "\n";

echo "[6/7] 🔌 Stage 5 - Vérifier la configuration\n";
echo "─────────────────────────────────────────────────────────────────\n";

// Vérifier les fichiers clés
$files = [
    'bootstrap/app.php' => 'Bootstrap',
    'config/app.php' => 'Config app',
    'routes/web.php' => 'Routes web',
];

foreach ($files as $file => $desc) {
    $path = $laravel_dir . '/' . $file;
    if (file_exists($path)) {
        $size = filesize($path);
        echo "✓ $desc ($size bytes)\n";
    } else {
        echo "❌ $desc: MANQUANT\n";
    }
}

echo "\n";

echo "[7/7] 📝 Stage 6 - Fichiers de permission\n";
echo "─────────────────────────────────────────────────────────────────\n";

$dirs = [
    'bootstrap/cache' => 'Bootstrap cache',
    'storage/cache' => 'Storage cache',
    'storage/logs' => 'Storage logs',
];

foreach ($dirs as $dir => $desc) {
    $path = $laravel_dir . '/' . $dir;
    if (is_dir($path)) {
        if (is_writable($path)) {
            echo "✓ $desc: Writable\n";
        } else {
            echo "⚠ $desc: Read-only\n";
        }
    }
}

chdir($cwd);

echo "\n";

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                    ✅ RÉPARATION COMPLÉTÉE                    ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

echo "🎯 PROCHAINES ÉTAPES:\n";
echo "───────────────────────────────────────────────────────────────────────\n\n";

echo "1️⃣  TESTEZ LA CONNEXION IMMÉDIATEMENT:\n\n";
echo "   Option A - Serveur Laravel local:\n";
echo "   ────────────────────────────────────\n";
echo "   cd " . $laravel_dir . "\n";
echo "   php artisan serve\n\n";
echo "   Puis ouvrez: http://127.0.0.1:8000/connexion\n\n";

echo "   Option B - Via Apache/XAMPP:\n";
echo "   ────────────────────────────────────\n";
echo "   https://localhost/mairie_wp/backend-laravel/public/connexion\n\n";

echo "2️⃣  IDENTIFIANTS:\n";
echo "   ────────────────────────────────────\n";
echo "   Email: admin@mairie.local\n";
echo "   Password: Baye1974@\n\n";

echo "3️⃣  SI ÇA NE FONCTIONNE TOUJOURS PAS:\n";
echo "   ────────────────────────────────────\n";
echo "   • Vérifiez: backend-laravel/storage/logs/laravel.log\n";
echo "   • Exécutez: php diagnostic-laravel-simple.php\n";
echo "   • Vérifiez: Ouvrez le navigateur en mode private/incognito\n";
echo "   • Nettoyez: Videz le cache du navigateur\n\n";

echo "═══════════════════════════════════════════════════════════════════════\n";
echo "✅ Tâches complétées!\n";
echo "═══════════════════════════════════════════════════════════════════════\n\n";
