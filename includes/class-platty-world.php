<?php
/**
 * Classe principal do plugin
 */
class Platty_World {
    
    /**
     * Inicializar o plugin
     */
    public function __construct() {
        // Adicionar ações e filtros
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_shortcode('platty_world', array($this, 'render_globe'));
    }
    
    /**
     * Executar o plugin
     */
    public function run() {
        // Inicializar o plugin
    }
    
    /**
     * Registrar e carregar scripts e estilos
     */
    public function enqueue_scripts() {
        // Registrar scripts
        wp_register_script(
            'globe-gl', 
            PLATTY_WORLD_PLUGIN_URL . 'assets/js/libs/globe.gl.min.js',
            array(), 
            PLATTY_WORLD_VERSION, 
            true
        );
        
        // Registrar e carregar o script principal
        wp_register_script(
            'platty-world-main',
            PLATTY_WORLD_PLUGIN_URL . 'assets/js/platty-world.js',
            array('jquery', 'globe-gl'),
            PLATTY_WORLD_VERSION,
            true
        );
        
        // Registrar estilos
        wp_register_style(
            'platty-world-styles',
            PLATTY_WORLD_PLUGIN_URL . 'assets/css/platty-world.css',
            array(),
            PLATTY_WORLD_VERSION
        );
    }
    
    /**
     * Renderizar o globo através do shortcode
     */
    public function render_globe($atts) {
        // Extrair atributos
        $attributes = shortcode_atts(
            array(
                'height' => '500px',
                'width' => '100%',
                'background_color' => '#000011',
                'fullscreen' => 'false',
            ),
            $atts
        );
        
        // Carregar scripts e estilos
        wp_enqueue_script('globe-gl');
        wp_enqueue_script('platty-world-main');
        wp_enqueue_style('platty-world-styles');
        
        // Buscar pontos do banco de dados
        global $wpdb;
        $table_name = $wpdb->prefix . 'platty_world_points';
        $points = $wpdb->get_results($wpdb->prepare("SELECT * FROM `{$wpdb->prefix}platty_world_points`"), ARRAY_A);
        
        // Localizar o script
        wp_localize_script('platty-world-main', 'plattyWorldData', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'points' => $points,
            'nonce' => wp_create_nonce('platty_world_nonce'),
            'fullscreen' => ($attributes['fullscreen'] === 'true')
        ));
        
        // Definir classes e estilos com base nos atributos
        $container_class = 'platty-world-container';
        $container_style = 'width:' . esc_attr($attributes['width']) . '; height:' . esc_attr($attributes['height']) . '; background-color:' . esc_attr($attributes['background_color']) . ';';
        
        // Adicionar classe e estilos para tela cheia se solicitado
        if ($attributes['fullscreen'] === 'true') {
            $container_class .= ' platty-world-fullscreen';
            $container_style .= ' position:fixed; top:0; left:0; z-index:9999; width:100%; height:100vh; border-radius:0;';
        }
        
        // Gerar HTML
        $html = '<div class="' . $container_class . '" style="' . $container_style . '">';
        $html .= '<div id="platty-world-globe" class="platty-world-globe"></div>';
        $html .= '<div id="platty-world-tooltip" class="platty-world-tooltip"></div>';
        
        // Adicionar botão de fechar se estiver em modo tela cheia
        if ($attributes['fullscreen'] === 'true') {
            $html .= '<button id="platty-world-close" class="platty-world-close-btn">&times;</button>';
        }
        
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Obter pontos do banco de dados
     */
    public function get_points() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'platty_world_points';
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM `{$wpdb->prefix}platty_world_points`"), ARRAY_A);
    }
} 