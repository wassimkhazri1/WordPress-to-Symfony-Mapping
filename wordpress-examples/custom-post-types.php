<?php
// Création d'un type "Produit" dans WordPress
add_action('init', function() {
    register_post_type('product', [
        'labels'      => ['name' => 'Produits'],
        'public'      => true,
        'has_archive' => true,
        'supports'    => ['title', 'editor', 'thumbnail', 'custom-fields']
    ]);
});