<?php
require 'wp-load.php';

echo "=== Diagnostic Laravel Portal Configuration ===\n\n";

// Check if functions exist
if (function_exists('mairie_civique_is_laravel_portal_enabled')) {
    echo "✅ Function mairie_civique_is_laravel_portal_enabled() exists\n";
    $is_enabled = mairie_civique_is_laravel_portal_enabled();
    echo "   Portal Enabled: " . ($is_enabled ? "✅ YES" : "❌ NO") . "\n";
} else {
    echo "❌ Function does not exist\n";
}

if (function_exists('mairie_civique_get_laravel_app_url')) {
    echo "\n✅ Function mairie_civique_get_laravel_app_url() exists\n";
    $app_url = mairie_civique_get_laravel_app_url();
    echo "   App URL: $app_url\n";
} else {
    echo "❌ Function does not exist\n";
}

// Check configuration sources
$option_value = get_option('mairie_laravel_app_url', 'NOT SET');
$constant_value = defined('MAIRIE_LARAVEL_APP_URL') ? MAIRIE_LARAVEL_APP_URL : 'NOT DEFINED';

echo "\n=== Configuration Sources ===\n";
echo "Option 'mairie_laravel_app_url': $option_value\n";
echo "Constant 'MAIRIE_LARAVEL_APP_URL': $constant_value\n";

// Quick cards check
echo "\n=== Quick Cards Check ===\n";
if (function_exists('mairie_civique_get_space_url')) {
    $test_urls = array(
        'services'             => mairie_civique_get_space_url('services'),
        'actualites'           => mairie_civique_get_space_url('actualites'),
        'contact'              => mairie_civique_get_space_url('contact'),
        'equipe-municipale'    => mairie_civique_get_space_url('equipe-municipale'),
        'connexion'            => mairie_civique_get_space_url('connexion'),
    );
    
    foreach ($test_urls as $name => $url) {
        echo "  $name: " . ($url ? $url : "❌ EMPTY") . "\n";
    }
} else {
    echo "❌ Function mairie_civique_get_space_url() does not exist\n";
}
?>

