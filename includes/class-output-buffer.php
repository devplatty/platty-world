<?php
/**
 * Classe para gerenciar o buffer de saída e evitar problemas de headers already sent
 */
class Platty_World_Output_Buffer {
    
    /**
     * Iniciar o buffer de saída
     */
    public static function start() {
        ob_start();
    }
    
    /**
     * Limpar o buffer de saída
     */
    public static function clean() {
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
    }
    
    /**
     * Finalizar o buffer de saída
     */
    public static function flush() {
        if (ob_get_level() > 0) {
            ob_end_flush();
        }
    }
    
    /**
     * Inicializar a classe
     */
    public static function init() {
        // Iniciar buffer de saída para todas as páginas da área administrativa
        add_action('admin_init', array(__CLASS__, 'start'), 1);
        
        // Iniciar buffer para requisições AJAX
        add_action('wp_ajax_platty_world_save_point', array(__CLASS__, 'start'), 1);
        add_action('wp_ajax_platty_world_delete_point', array(__CLASS__, 'start'), 1);
        add_action('wp_ajax_platty_world_import_points', array(__CLASS__, 'start'), 1);
    }
}

// Inicializar a classe
Platty_World_Output_Buffer::init(); 