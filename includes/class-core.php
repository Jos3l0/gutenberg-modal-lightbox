<?php
/**
 * Clase Core - Lógica principal del plugin
 *
 * @package GutenbergModalLightbox
 */

class GML_Core {
    
    /**
     * Constructor
     */
    public function __construct() {
        // Modificar HTML de imágenes en el frontend
        add_filter('render_block', array($this, 'modify_image_block_output'), 10, 2);
        
        // Agregar datos de imágenes al footer
        add_action('wp_footer', array($this, 'add_modal_container'));
        
        // Registrar hooks AJAX seguros
        add_action('wp_ajax_gml_get_image_data', array($this, 'ajax_get_image_data'));
        add_action('wp_ajax_nopriv_gml_get_image_data', array($this, 'ajax_get_image_data'));
    }
    
    /**
     * Modificar salida de bloques de imagen y galería
     */
    public function modify_image_block_output($block_content, $block) {
        // Solo procesar en frontend
        if (is_admin()) {
            return $block_content;
        }
        
        // Procesar bloque de imagen individual
        if ($block['blockName'] === 'core/image') {
            return $this->process_image_block($block_content, $block);
        }
        
        // Procesar bloque de galería
        if ($block['blockName'] === 'core/gallery') {
            return $this->process_gallery_block($block_content, $block);
        }
        
        return $block_content;
    }
    
    /**
     * Procesar bloque de imagen individual
     */
    private function process_image_block($content, $block) {
        // Extraer ID de la imagen
        $image_id = isset($block['attrs']['id']) ? absint($block['attrs']['id']) : 0;
        
        if ($image_id === 0) {
            return $content;
        }
        
        // Obtener URL de imagen grande para modal
        $image_full = wp_get_attachment_image_url($image_id, 'full');
        $image_full = GML_Security::sanitize_image_url($image_full);
        
        if (empty($image_full)) {
            return $content;
        }
        
        // Agregar atributos data para el modal
        $content = str_replace(
            '<img ',
            sprintf(
                '<img data-gml-modal="%s" data-gml-id="%s" ',
                esc_attr($image_full),
                $image_id
            ),
            $content
        );
        
        // Envolver en link si no tiene
        if (strpos($content, '<a') === false) {
            $content = sprintf(
                '<a href="%s" class="gml-trigger" data-gml-modal="%s" data-gml-id="%s">%s</a>',
                esc_url($image_full),
                esc_attr($image_full),
                $image_id,
                $content
            );
        }
        
        return $content;
    }
    
    /**
     * Procesar bloque de galería
     */
    private function process_gallery_block($content, $block) {
        // Extraer imágenes de la galería
        $images = isset($block['attrs']['ids']) ? $block['attrs']['ids'] : array();
        
        if (empty($images) || !is_array($images)) {
            return $content;
        }
        
        // Construir array de imágenes para data attribute
        $gallery_data = array();
        foreach ($images as $image_id) {
            $image_url = wp_get_attachment_image_url($image_id, 'full');
            $image_url = GML_Security::sanitize_image_url($image_url);
            
            if (!empty($image_url)) {
                $gallery_data[] = array(
                    'id' => absint($image_id),
                    'url' => $image_url,
                    'caption' => wp_get_attachment_caption($image_id)
                );
            }
        }
        
        // Agregar atributo de galería al contenedor
        if (!empty($gallery_data)) {
            $gallery_json = json_encode($gallery_data);
            $gallery_json = htmlspecialchars($gallery_json, ENT_QUOTES, 'UTF-8');
            
            $content = str_replace(
                '<figure ',
                sprintf(
                    '<figure data-gml-gallery="%s" ',
                    $gallery_json
                ),
                $content
            );
        }
        
        return $content;
    }
    
    /**
     * Agregar contenedor del modal al footer
     */
    public function add_modal_container() {
        // Nonce oculto para peticiones AJAX
        $nonce = GML_Security::generate_frontend_nonce();
        ?>
        <!-- Gutenberg Modal Lightbox Container -->
        <div id="gml-modal" class="gml-modal" style="display: none;" data-nonce="<?php echo esc_attr($nonce); ?>">
            <div class="gml-modal-overlay"></div>
            <div class="gml-modal-content">
                <button class="gml-modal-close" aria-label="Cerrar">&times;</button>
                <button class="gml-modal-prev" aria-label="Anterior">&#10094;</button>
                <button class="gml-modal-next" aria-label="Siguiente">&#10095;</button>
                <div class="gml-modal-image-container">
                    <img src="" alt="" class="gml-modal-image">
                </div>
                <div class="gml-modal-caption"></div>
                <div class="gml-modal-counter"></div>
            </div>
        </div>
        <?php
    }
    
    /**
     * AJAX handler para obtener datos de imagen
     */
    public function ajax_get_image_data() {
        // Verificar nonce
        GML_Security::verify_ajax_nonce();
        
        // Obtener y sanitizar ID
        $image_id = isset($_POST['image_id']) ? absint($_POST['image_id']) : 0;
        
        if ($image_id === 0) {
            wp_send_json_error('ID de imagen inválido');
        }
        
        // Obtener datos de la imagen
        $image_data = array(
            'id' => $image_id,
            'url' => wp_get_attachment_image_url($image_id, 'full'),
            'caption' => wp_get_attachment_caption($image_id),
            'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true)
        );
        
        // Sanitizar datos
        $image_data['url'] = GML_Security::sanitize_image_url($image_data['url']);
        $image_data['caption'] = GML_Security::escape_html($image_data['caption']);
        $image_data['alt'] = GML_Security::escape_attr($image_data['alt']);
        
        if (empty($image_data['url'])) {
            wp_send_json_error('URL de imagen inválida');
        }
        
        wp_send_json_success($image_data);
    }
}
