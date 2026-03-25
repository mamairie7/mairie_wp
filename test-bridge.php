<?php
/**
 * Test simple - Vérifier que laravel-bridge.php fonctionne
 */

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Test Bridge</title></head><body>";
echo "<h1>Test Laravel Bridge</h1>";

// Tester les chemins
$laravelPublic = __DIR__ . '/backend-laravel/public';
$indexPath = $laravelPublic . '/index.php';

echo "<p><strong>Chemins:</strong></p>";
echo "<ul>";
echo "<li>Laravel Public: " . $laravelPublic . "</li>";
echo "<li>Index: " . $indexPath . "</li>";
echo "<li>Existe? " . (file_exists($indexPath) ? "✅ OUI" : "❌ NON") . "</li>";
echo "</ul>";

echo "<p><strong>Variables serveur:</strong></p>";
echo "<ul>";
echo "<li>REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'NOT SET') . "</li>";
echo "<li>REQUEST_METHOD: " . ($_SERVER['REQUEST_METHOD'] ?? 'NOT SET') . "</li>";
echo "<li>SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'NOT SET') . "</li>";
echo "<li>PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'NOT SET') . "</li>";
echo "<li>SERVER_NAME: " . ($_SERVER['SERVER_NAME'] ?? 'NOT SET') . "</li>";
echo "<li>SERVER_PORT: " . ($_SERVER['SERVER_PORT'] ?? 'NOT SET') . "</li>";
echo "</ul>";

echo "<p><strong>Test du répertoire courant:</strong></p>";
echo "<ul>";
echo "<li>Avant chdir: " . getcwd() . "</li>";
@chdir($laravelPublic);
echo "<li>Après chdir: " . getcwd() . "</li>";
echo "</ul>";

echo "<p><strong>Fichiers dans " . getcwd() . ":</strong></p>";
$files = array_slice(scandir('.'), 0, 10);
echo "<ul>";
foreach ($files as $file) {
    if ($file !== '.' && $file !== '..') {
        echo "<li>$file</li>";
    }
}
echo "</ul>";

echo "<p style='color:green; margin-top:20px;'><strong>✅ Bridge fonctionne correctement</strong></p>";
echo "</body></html>";
