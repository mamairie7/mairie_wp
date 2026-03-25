<?php
/**
 * Analyse des Erreurs Laravel
 */

echo "════════════════════════════════════════════════════════════════\n";
echo "🔎 ANALYSE DES ERREURS LARAVEL\n";
echo "════════════════════════════════════════════════════════════════\n\n";

$log_file = __DIR__ . '/backend-laravel/storage/logs/laravel.log';

if (!file_exists($log_file)) {
    echo "❌ Fichier de log non trouvé\n";
    exit(1);
}

// Lire le log complet
$content = file_get_contents($log_file);

// Parser les erreurs - chercher les patterns d'exception
$errors = [];

// Détecter les patterns d'erreur
if (preg_match_all('/\[(.+?)\]\s+(\w+)\.(\w+):\s+(.+?)\n/', $content, $matches, PREG_SET_ORDER)) {
    echo "ERREURS DÉTECTÉES: " . count($matches) . "\n";
    echo "───────────────────────────────────────────────────────────────────\n\n";
    
    $unique_errors = [];
    foreach ($matches as $match) {
        $error_key = $match[4]; // Message d'erreur
        if (!isset($unique_errors[$error_key])) {
            $unique_errors[$error_key] = [
                'time' => $match[1],
                'level' => $match[2],
                'channel' => $match[3],
                'message' => $match[4],
                'count' => 0
            ];
        }
        $unique_errors[$error_key]['count']++;
    }
    
    foreach ($unique_errors as $error) {
        $icon = '';
        switch ($error['level']) {
            case 'ERROR': $icon = '❌'; break;
            case 'WARNING': $icon = '⚠️'; break;
            case 'ALERT': $icon = '🚨'; break;
            case 'CRITICAL': $icon = '💥'; break;
            default: $icon = 'ℹ️';
        }
        
        echo "$icon [{$error['level']}] {$error['message']}\n";
        echo "   Occurences: {$error['count']}\n";
        echo "   Dernier: {$error['time']}\n\n";
    }
}

// Chercher des exceptions spécifiques
echo "\n════════════════════════════════════════════════════════════════\n";
echo "ANALYSE DÉTAILLÉE DES EXCEPTIONS\n";
echo "════════════════════════════════════════════════════════════════\n\n";

// Exception patterns
$patterns = [
    'TokenMismatchException' => 'Erreur CSRF - Token manquant',
    'ModelNotFoundException' => 'Modèle non trouvé',
    'AuthenticationException' => 'Problème d\'authentification',
    'AuthorizationException' => 'Problème d\'autorisation',
    'ValidationException' => 'Erreur de validation',
    'ConnectionException' => 'Problème de connexion BD',
    'QueryException' => 'Erreur requête SQL',
    'ClassNotFoundException' => 'Classe manquante',
    'MethodNotAllowedHttpException' => 'Méthode HTTP non autorisée',
    'NotFoundHttpException' => 'Route non trouvée (404)',
];

foreach ($patterns as $exception => $description) {
    if (strpos($content, $exception) !== false) {
        $count = substr_count($content, $exception);
        echo "😟 $exception ($count fois)\n";
        echo "   Signification: $description\n";
        
        // Chercher la ligne exacte
        if (preg_match('/' . preg_quote($exception) . '.*?(?:\n|$)/', $content, $match)) {
            echo "   Détail: " . htmlspecialchars(substr($match[0], 0, 100)) . "\n";
        }
        echo "\n";
    }
}

// Erreurs Laravel spécifiques
echo "\n════════════════════════════════════════════════════════════════\n";
echo "VÉRIFICATIONS SPÉCIFIQUES\n";
echo "════════════════════════════════════════════════════════════════\n\n";

$checks = [
    'middleware' => 'Problème de middleware',
    'provider' => 'Problème de service provider',
    'undefined' => 'Variable/classe non définie',
    'call undefined' => 'Appel de méthode non définie',
    'cannot find' => 'Fichier/ressource non trouvée',
    'CORS' => 'Problème CORS (Cross-Origin)',
];

foreach ($checks as $keyword => $description) {
    if (stripos($content, $keyword) !== false) {
        $count = substr_count(strtolower($content), strtolower($keyword));
        echo "⚠️  $description ($count mentions)\n";
    }
}

echo "\n════════════════════════════════════════════════════════════════\n";
echo "DERNIÈRES 20 LIGNES DU LOG\n";
echo "════════════════════════════════════════════════════════════════\n\n";

$lines = file($log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$recent = array_slice($lines, -20);

foreach ($recent as $line) {
    $display = strlen($line) > 120 ? substr($line, 0, 120) . '...' : $line;
    echo htmlspecialchars($display) . "\n";
}

echo "\n";
