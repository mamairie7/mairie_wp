<?php
/**
 * Test simple - La classe PortalController est-elle accessible?
 */

$laravel_dir = __DIR__ . '/backend-laravel';

// Charger l'autoload
require $laravel_dir . '/vendor/autoload.php';

// Tester la classe
echo "\n════════════════════════════════════════════════════════════════\n";
echo "🔍 VÉRIFICATION CLASSE PortalController\n";
echo "════════════════════════════════════════════════════════════════\n\n";

// Test 1: Classe existe
if (class_exists('App\\Http\\Controllers\\Web\\PortalController')) {
    echo "✅ CLASSE TROUVÉE!\n";
    echo "   La classe est accessible via l'autoload\n";
    echo "   Namespace: App\\Http\\Controllers\\Web\n";
    echo "   Classe: PortalController\n\n";
    echo "✅ LARAVEL PEUT MAINTENANT CHARGER LE CONTRÔLEUR!\n\n";
} else {
    echo "❌ CLASSE NON ACCESSIBLE\n";
    echo "   L'autoload ne peut pas trouver la classe\n\n";
}

// Test 2: Vérifier les méthodes principales
try {
    $reflection = new ReflectionClass('App\\Http\\Controllers\\Web\\PortalController');
    $methods = $reflection->getMethods();
    
    echo "📋 MÉTHODES DISPONIBLES:\n";
    echo "──────────────────────────────────────────────────────────────\n";
    
    $public_count = 0;
    foreach ($methods as $method) {
        if ($method->isPublic() && !$method->isStatic()) {
            echo "  • " . $method->getName() . "()\n";
            $public_count++;
            if ($public_count >= 10) {
                echo "  + " . (count($methods) - 10) . " autres méthodes...\n";
                break;
            }
        }
    }
    echo "\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}

echo "════════════════════════════════════════════════════════════════\n";
echo "✅ TEST TERMINÉ\n";
echo "════════════════════════════════════════════════════════════════\n\n";

echo "🚀 VOUS POUVEZ MAINTENANT:\n\n";
echo "1. Relancer: php artisan serve\n";
echo "2. Ouvrir: http://127.0.0.1:8000/connexion\n";
echo "3. Vous connecter avec: admin@mairie.local / Baye1974@\n\n";
