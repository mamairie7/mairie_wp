<?php
/**
 * Test pour diagnos reviewer la route du recensement
 */

$laravel_dir = __DIR__ . '/backend-laravel';

// Charger l'autoload
require $laravel_dir . '/vendor/autoload.php';
require $laravel_dir . '/bootstrap/app.php';

// Créer l'application Laravel
$app = require $laravel_dir . '/bootstrap/app.php';

echo "<h2>🔍 Diagnostic Route Recensement</h2>";
echo "<pre>";

// Afficher les routes concernées
echo "✓ Vérification des routes:\n";
try {
    $url = route('portal.citoyen.recensement');
    echo "✅ Route 'portal.citoyen.recensement' OK\n";
    echo "   URL générée: " . $url . "\n";
} catch (Exception $e) {
    echo "❌ Erreur route: " . $e->getMessage() . "\n";
}

try {
    $url = route('portal.citoyen.recensement.store');
    echo "✅ Route 'portal.citoyen.recensement.store' OK\n";
    echo "   URL générée: " . $url . "\n";
} catch (Exception $e) {
    echo "❌ Erreur route: " . $e->getMessage() . "\n";
}

// Vérifier la configuration
echo "\n\nConfiguration Laravel:\n";
echo "APP_URL: " . config('app.url') . "\n";
echo "APP_ENV: " . config('app.env') . "\n";

echo "</pre>";
?>
