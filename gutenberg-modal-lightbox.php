<?php
/**
 * Plugin Name: DGE Modal Lightbox
 * Plugin URI: https://mendoza.edu.ar
 * Description: Convierte imágenes y galerías de Gutenberg en modal lightbox con navegación táctil
 * Version: 2.0.0
 * Author: DGE Portal Educativo Gob. de Mendoza.
 * License: GPL v2 or later
 * Text Domain: gutenberg-modal-lightbox
 * Domain Path: /languages
 *
 * @package GutenbergModalLightbox
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes del plugin
define('GML_VERSION', '2.0.0');
define('GML_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GML_PLUGIN_URL', plugin_dir_url(__FILE__));
define('GML_NONCE_ACTION', 'gml_lightbox_nonce');
define('GML_NONCE_NAME', 'gml_security');

// Cargar clases principales
require_once GML_PLUGIN_DIR . 'includes/class-security.php';
require_once GML_PLUGIN_DIR . 'includes/class-assets.php';
require_once GML_PLUGIN_DIR . 'includes/class-core.php';

// Inicializar plugin
function gml_init() {
    // Verificar versión de WordPress
    if (version_compare(get_bloginfo('version'), '5.0', '<')) {
        add_action('admin_notices', function() {
            echo '<div class="error"><p>' . esc_html__('Gutenberg Modal Lightbox requiere WordPress 5.0 o superior.', 'gutenberg-modal-lightbox') . '</p></div>';
        });
        return;
    }
    
    // Inicializar clases
    new GML_Security();
    new GML_Assets();
    new GML_Core();
}
add_action('plugins_loaded', 'gml_init');

// Activación del plugin
function gml_activate() {
    // Verificar permisos
    if (!current_user_can('activate_plugins')) {
        return;
    }
    
    // Establecer versión
    update_option('gml_version', GML_VERSION);
    
    // Limpiar caché de rewrite rules
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'gml_activate');

// Desactivación del plugin
function gml_deactivate() {
    // Verificar permisos
    if (!current_user_can('activate_plugins')) {
        return;
    }
    
    // Limpiar opciones
    delete_option('gml_version');
    
    // Limpiar caché
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'gml_deactivate');
