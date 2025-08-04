<?php
// Hook après sauvegarde d'un produit
add_action('save_post_product', function($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    update_post_meta($post_id, 'last_updated', time());
});