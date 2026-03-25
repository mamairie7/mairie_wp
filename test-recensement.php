<?php
/**
 * Test diagnostic - Vérifier si la route /recensement fonctionne
 */

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║  TEST DIAGNOSTIC - Route /recensement                          ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// Tester l'accès file system
$laravel_dir = __DIR__ . '/backend-laravel';

echo "1️⃣  Fichiers Laravel\n";
echo "   ✓ public/index.php: " . (file_exists($laravel_dir . '/public/index.php') ? '✅ OK' : '❌ MANQUANT') . "\n";
echo "   ✓ routes/web.php: " . (file_exists($laravel_dir . '/routes/web.php') ? '✅ OK' : '❌ MANQUANT') . "\n";
echo "   ✓ laravel-bridge.php: " . (file_exists(__DIR__ . '/laravel-bridge.php') ? '✅ OK' : '❌ MANQUANT') . "\n\n";

// Charger Laravel
echo "2️⃣  Vérification des routes Laravel\n";
require $laravel_dir . '/vendor/autoload.php';

// Initialiser l'app Laravel
try {
    $app = require $laravel_dir . '/bootstrap/app.php';
    echo "   ✓ Application Laravel chargée\n";
    
    // Récupérer la liste des routes
    $routes = $app['router']->getRoutes();
    echo "   ✓ " . count($routes) . " routes trouvées\n";
    
    // Chercher la route de recensement
    $recordFound = false;
    foreach ($routes as $route) {
        if (strpos($route->uri(), 'recensement') !== false) {
            echo "   ✓ Route trouvée: " . $route->uri() . " -> " . implode(', ', $route->methods()) . "\n";
            $recordFound = true;
        }
    }
    
    if (!$recordFound) {
        echo "   ⚠️  Route /recensement non trouvée\n";
    }
    echo "\n";
    
} catch (Exception $e) {
    echo "   ⚠️  Erreur lors du chargement: " . $e->getMessage() . "\n\n";
}

// Test la classe PortalController
echo "3️⃣  Vérification PortalController\n";
if (class_exists('App\Http\Controllers\Web\PortalController')) {
    echo "   ✅ PortalController trouvée\n\n";
    
    // Vérifier les méthodes
    $controller = new ReflectionClass('App\Http\Controllers\Web\PortalController');
    if ($controller->hasMethod('recensement')) {
        echo "   ✅ Méthode recensement() existe\n";
    } else {
        echo "   ❌ Méthode recensement() NOT FOUND\n";
    }
    
    if ($controller->hasMethod('storeRecensement')) {
        echo "   ✅ Méthode storeRecensement() existe\n\n";
    } else {
        echo "   ❌ Méthode storeRecensement() NOT FOUND\n\n";
    }
} else {
    echo "   ❌ PortalController NOT FOUND\n\n";
}

// Vérifier si on est dans une requête HTTP
echo "4️⃣  Environnement HTTP\n";
echo "   REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'NOTSET') . "\n";
echo "   REQUEST_METHOD: " . ($_SERVER['REQUEST_METHOD'] ?? 'NOTSET') . "\n";
echo "   SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'NOTSET') . "\n";
echo "   PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'NOTSET') . "\n\n";

echo "5️⃣  Test d'accès\n";
echo "   Accédez à: http://localhost/mairie_wp/recensement\n";
echo "   ou depuis WP frontend: http://mairie_wp/connexion\n\n";

echo "════════════════════════════════════════════════════════════════\n";
echo "✅ Diagnostic complété\n";
echo "════════════════════════════════════════════════════════════════\n";
