<?php
/**
 * Clase para manejo de assets (CSS/JS)
 *
 * @package GutenbergModalLightbox
 */

class GML_Assets {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'register_assets'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }
    
    /**
     * Registrar assets
     */
    public function register_assets() {
        // Registrar CSS
        wp_register_style(
            'gml-modal-css',
            GML_PLUGIN_URL . 'assets/css/modal.css',
            array(),
            GML_VERSION
        );
        
        // Registrar JS
        wp_register_script(
            'gml-modal-js',
            GML_PLUGIN_URL . 'assets/js/modal.js',
            array('jquery'),
            GML_VERSION,
            true
        );
        
        // Localizar script con datos seguros
        wp_localize_script(
            'gml-modal-js',
            'gml_ajax',
            array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => GML_Security::generate_frontend_nonce(),
                'site_url' => site_url(),
                'plugin_url' => GML_PLUGIN_URL,
                'version' => GML_VERSION
            )
        );
    }
    
    /**
     * Cargar assets en frontend
     */
    public function enqueue_frontend_assets() {
        // Solo cargar si hay contenido con imágenes
        if ($this->has_gutenberg_images()) {
            wp_enqueue_style('gml-modal-css');
            wp_enqueue_script('gml-modal-js');
        }
    }
    
    /**
     * Cargar assets en admin
     */
    public function enqueue_admin_assets($hook) {
        // Solo en editor de posts/páginas
        if ('post.php' === $hook || 'post-new.php' === $hook) {
            wp_enqueue_style('gml-modal-css');
        }
    }
    
    /**
     * Verificar si el contenido tiene imágenes de Gutenberg
     */
    private function has_gutenberg_images() {
        // Si es single post/page, verificar contenido
        if (is_singular()) {
            global $post;
            if (isset($post->post_content)) {
                return has_block('core/image', $post) || 
                       has_block('core/gallery', $post) ||
                       strpos($post->post_content, 'wp-block-image') !== false ||
                       strpos($post->post_content, 'wp-block-gallery') !== false;
            }
        }
        
        // Por seguridad, cargar condicionalmente basado en filtro
        return apply_filters('gml_load_assets', is_singular());
    }
}
