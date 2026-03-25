<?php
require 'wp-load.php';

echo "=== Checking WordPress Pages ===\n\n";

$slugs = array(
    'services',
    'actualites',
    'contact',
    'equipe-municipale',
    'historique',
    'espace-citoyen',
    'espace-admin',
    'espace-agent',
    'mes-demandes',
);

foreach ($slugs as $slug) {
    $page = get_page_by_path($slug);
    if ($page instanceof WP_Post) {
        echo "✅ Page found: $slug (ID: {$page->ID}) -> " . get_permalink($page) . "\n";
    } else {
        echo "❌ Page NOT found: $slug\n";
    }
}

echo "\n=== Creating Missing Pages ===\n";

$pages_to_create = array(
    'services'          => 'Services',
    'actualites'        => 'Actualités',
    'contact'           => 'Contact',
    'equipe-municipale' => 'Équipe municipale',
    'historique'        => 'Historique',
);

foreach ($pages_to_create as $slug => $title) {
    $existing = get_page_by_path($slug);
    if (!$existing instanceof WP_Post) {
        $page_id = wp_insert_post(array(
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => $title,
            'post_name'   => $slug,
            'post_content' => '<p>Contenu de ' . $title . '</p>',
        ));
        
        if ($page_id) {
            echo "✅ Created: $slug (ID: $page_id)\n";
        } else {
            echo "❌ Failed to create: $slug\n";
        }
    } else {
        echo "⚠️  Already exists: $slug\n";
    }
}
?>
