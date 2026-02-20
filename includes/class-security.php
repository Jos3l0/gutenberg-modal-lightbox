<?php
/**
 * Clase de Seguridad para Gutenberg Modal Lightbox
 *
 * @package GutenbergModalLightbox
 */

class GML_Security {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_filter('wp_headers', array($this, 'add_security_headers'));
    }
    
    /**
     * Agregar headers de seguridad
     */
    public function add_security_headers($headers) {
        if (!is_admin()) {
            $headers['X-Content-Type-Options'] = 'nosniff';
            $headers['X-Frame-Options'] = 'SAMEORIGIN';
            $headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
        }
        return $headers;
    }
    
    /**
     * Validar y sanitizar URL de imagen
     */
    public static function sanitize_image_url($url) {
        if (empty($url)) {
            return '';
        }
        
        // Escapar URL
        $url = esc_url_raw($url);
        
        // Validar que sea URL del mismo sitio
        $site_url = site_url();
        if (strpos($url, $site_url) !== 0 && strpos($url, '/') !== 0) {
            return '';
        }
        
        return $url;
    }
    
    /**
     * Sanitizar ID de imagen
     */
    public static function sanitize_image_id($id) {
        return absint($id);
    }
    
    /**
     * Validar nonce para peticiones AJAX
     */
    public static function verify_ajax_nonce() {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field($_POST['nonce']) : '';
        
        if (!wp_verify_nonce($nonce, GML_NONCE_ACTION)) {
            wp_send_json_error('Error de seguridad: nonce inválido', 403);
            exit;
        }
        
        return true;
    }
    
    /**
     * Generar nonce para el frontend
     */
    public static function generate_frontend_nonce() {
        return wp_create_nonce(GML_NONCE_ACTION);
    }
    
    /**
     * Escapar atributos HTML seguros
     */
    public static function escape_attr($value) {
        return esc_attr($value);
    }
    
    /**
     * Escapar HTML
     */
    public static function escape_html($value) {
        return esc_html($value);
    }
}
