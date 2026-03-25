<?php

declare(strict_types=1);

$laravelPublic = __DIR__ . '/backend-laravel/public';

// Gérer REQUEST_URI correctement
// Laravel s'attend à ce que REQUEST_URI contienne le chemin de la requête originale
// Après la réécriture Apache, REQUEST_URI reste inchangé et contient le chemin original

// Si REQUEST_URI contient /mairie_wp/, on le laisse (c'est correct)
// Si par chance REQUEST_URI ne commence pas par /mairie_wp/, on l'ajoute
if (isset($_SERVER['REQUEST_URI'])) {
    if (strpos($_SERVER['REQUEST_URI'], '/mairie_wp/') !== 0 && strpos($_SERVER['REQUEST_URI'], '/mairie_wp') !== 0) {
        // REQUEST_URI ne commence pas par /mairie_wp, donc on l'ajoute
        // (Ne devrait normalement jamais arriver ici)
    }
}

// Configuration pour Laravel
$_SERVER['SCRIPT_FILENAME'] = $laravelPublic . '/index.php';
$_SERVER['SCRIPT_NAME'] = '/mairie_wp/index.php';
$_SERVER['PHP_SELF'] = '/mairie_wp/index.php';

// Changer vers le répertoire public de Laravel
chdir($laravelPublic);

// Démarrer Laravel
require $laravelPublic . '/index.php';
