<?php
/**
 * Classe de administração do plugin
 */
class Platty_World_Admin {
    
    /**
     * Inicializar a parte admin do plugin
     */
    public function __construct() {
        // Adicionar menus e páginas de administração
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Registrar scripts e estilos para o admin
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        
        // Adicionar endpoints AJAX
        add_action('wp_ajax_platty_world_save_point', array($this, 'ajax_save_point'));
        add_action('wp_ajax_platty_world_delete_point', array($this, 'ajax_delete_point'));
        add_action('wp_ajax_platty_world_import_points', array($this, 'ajax_import_points'));
    }
    
    /**
     * Executar o plugin admin
     */
    public function run() {
        // Inicializar o plugin admin
    }
    
    /**
     * Adicionar menu de administração
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Platty World', 'platty-world'),
            __('Platty World', 'platty-world'),
            'manage_options',
            'platty-world',
            array($this, 'render_admin_page'),
            'dashicons-admin-site-alt3',
            20
        );
    }
    
    /**
     * Registrar e carregar scripts e estilos para o admin
     */
    public function enqueue_admin_scripts($hook) {
        // Carregar apenas na página de administração do plugin
        if ($hook != 'toplevel_page_platty-world') {
            return;
        }
        
        // Registrar scripts
        wp_enqueue_script(
            'globe-gl-admin', 
            PLATTY_WORLD_PLUGIN_URL . 'assets/js/libs/globe.gl.min.js',
            array(), 
            PLATTY_WORLD_VERSION, 
            true
        );
        
        // Registrar e carregar o script principal admin
        wp_enqueue_script(
            'platty-world-admin',
            PLATTY_WORLD_PLUGIN_URL . 'assets/js/platty-world-admin.js',
            array('jquery', 'globe-gl-admin'),
            PLATTY_WORLD_VERSION,
            true
        );
        
        // Localizar o script
        wp_localize_script('platty-world-admin', 'plattyWorldAdmin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('platty_world_admin_nonce'),
            'points' => $this->get_points()
        ));
        
        // Registrar estilos
        wp_enqueue_style(
            'platty-world-admin-styles',
            PLATTY_WORLD_PLUGIN_URL . 'assets/css/platty-world-admin.css',
            array(),
            PLATTY_WORLD_VERSION
        );
    }
    
    /**
     * Renderizar a página de administração
     */
    public function render_admin_page() {
        global $wpdb;
        
        // Verificar se há submissão direta do formulário (não-AJAX)
        if (isset($_POST['name']) && isset($_POST['platty_world_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['platty_world_nonce'])), 'platty_world_admin_nonce')) {
            // Processamento direto do formulário
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
            $lat = isset($_POST['lat']) ? floatval($_POST['lat']) : 0;
            $lng = isset($_POST['lng']) ? floatval($_POST['lng']) : 0;
            $population = isset($_POST['population']) ? intval($_POST['population']) : 1000000;
            $url = isset($_POST['url']) ? esc_url_raw(wp_unslash($_POST['url'])) : '';
            
            if (!empty($name) && $lat !== 0 && $lng !== 0) {
                $table_name = $wpdb->prefix . 'platty_world_points';
                
                $data = array(
                    'name' => $name,
                    'lat' => $lat,
                    'lng' => $lng,
                    'population' => $population,
                    'url' => $url,
                );
                
                // Atualizar ou inserir
                if ($id > 0) {
                    $wpdb->update($table_name, $data, array('id' => $id));
                } else {
                    $wpdb->insert($table_name, $data);
                }
                
                // Set success message using transients
                set_transient('platty_world_admin_message', __('Point saved successfully!', 'platty-world'), 45);
                
                // Redirecionar usando JavaScript em vez de wp_redirect
                echo '<script>window.location.href="' . esc_url(admin_url('admin.php?page=platty-world')) . '";</script>';
                exit;
            }
        }
        
        // Verificar se há mensagem de transient para exibir
        $message = get_transient('platty_world_admin_message');
        if ($message) {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($message) . '</p></div>';
            delete_transient('platty_world_admin_message');
        }
        
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('Platty World - Interactive Globe', 'platty-world'); ?></h1>
            
            <div class="platty-world-admin-container">
                <div class="platty-world-admin-sidebar">
                    <div class="postbox">
                        <h2 class="hndle"><?php echo esc_html__('Add Point', 'platty-world'); ?></h2>
                        <div class="inside">
                            <div id="platty-world-form-loading">
                                <?php echo esc_html__('Loading form...', 'platty-world'); ?>
                            </div>
                            <form id="platty-world-add-point-form" class="no-js" method="post">
                                <p>
                                    <label for="point-name"><?php echo esc_html__('Location Name:', 'platty-world'); ?></label>
                                    <input type="text" id="point-name" name="name" class="regular-text" required>
                                </p>
                                
                                <p>
                                    <label for="point-lat"><?php echo esc_html__('Latitude:', 'platty-world'); ?></label>
                                    <input type="number" id="point-lat" name="lat" class="regular-text" step="0.0001" required>
                                </p>
                                
                                <p>
                                    <label for="point-lng"><?php echo esc_html__('Longitude:', 'platty-world'); ?></label>
                                    <input type="number" id="point-lng" name="lng" class="regular-text" step="0.0001" required>
                                </p>
                                
                                <p>
                                    <label for="point-population"><?php echo esc_html__('Point Size:', 'platty-world'); ?></label>
                                    <input type="number" id="point-population" name="population" class="regular-text" min="1" value="1000000" required>
                                    <span class="description"><?php echo esc_html__('Affects the visual size of the point on the globe', 'platty-world'); ?></span>
                                </p>
                                
                                <p>
                                    <label for="point-url"><?php echo esc_html__('URL (optional):', 'platty-world'); ?></label>
                                    <input type="url" id="point-url" name="url" class="regular-text" placeholder="https://example.com">
                                </p>
                                
                                <input type="hidden" id="point-id" name="id" value="">
                                <?php wp_nonce_field('platty_world_admin_nonce', 'platty_world_nonce'); ?>
                                
                                <p>
                                    <button type="submit" class="button button-primary" id="platty-world-save-point">
                                        <?php echo esc_html__('Save Point', 'platty-world'); ?>
                                    </button>
                                    <button type="button" class="button" id="platty-world-reset-form" style="display: none;">
                                        <?php echo esc_html__('Cancel Edit', 'platty-world'); ?>
                                    </button>
                                </p>
                                
                                <!-- Message for JavaScript disabled -->
                                <noscript>
                                    <p class="description"><?php echo esc_html__('Note: Functionality may be limited without JavaScript. The form will be submitted normally, but you will need to reload the page to see changes.', 'platty-world'); ?></p>
                                </noscript>
                            </form>
                        </div>
                    </div>
                    
                    <div class="postbox">
                        <h2 class="hndle"><?php echo esc_html__('Import/Export', 'platty-world'); ?></h2>
                        <div class="inside">
                            <p>
                                <button type="button" class="button" id="platty-world-export">
                                    <?php echo esc_html__('Export Points', 'platty-world'); ?>
                                </button>
                                <button type="button" class="button" id="platty-world-import-trigger">
                                    <?php echo esc_html__('Import Points', 'platty-world'); ?>
                                </button>
                                <input type="file" id="platty-world-import" accept=".json" style="display: none;">
                            </p>
                            <div id="platty-world-export-output" style="display: none;">
                                <textarea id="platty-world-export-data" rows="5" class="large-text code" readonly></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="postbox">
                        <h2 class="hndle"><?php echo esc_html__('Shortcode', 'platty-world'); ?></h2>
                        <div class="inside">
                            <p><?php echo esc_html__('Use the shortcode below to display the globe on any page or post:', 'platty-world'); ?></p>
                            <code>[platty_world]</code>
                            
                            <p><?php echo esc_html__('Customization options:', 'platty-world'); ?></p>
                            <code>[platty_world height="600px" width="100%" background_color="#000011"]</code>
                            
                            <p><?php echo esc_html__('To display in fullscreen without rounded borders:', 'platty-world'); ?></p>
                            <code>[platty_world fullscreen="true"]</code>
                            
                            <p class="description"><?php echo esc_html__('Fullscreen mode takes up the entire browser window and includes a close button.', 'platty-world'); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="platty-world-admin-content">
                    <div class="postbox">
                        <h2 class="hndle"><?php echo esc_html__('Preview', 'platty-world'); ?></h2>
                        <div class="inside">
                            <div id="platty-world-preview" style="width: 100%; height: 400px; background-color: #000011;"></div>
                        </div>
                    </div>
                    
                    <div class="postbox">
                        <h2 class="hndle">
                            <?php echo esc_html__('Saved Points', 'platty-world'); ?>
                            <a href="#" id="add-new-point-btn" class="page-title-action"><?php echo esc_html__('Add New Point', 'platty-world'); ?></a>
                        </h2>
                        <div class="inside">
                            <table class="wp-list-table widefat fixed striped">
                                <thead>
                                    <tr>
                                        <th><?php echo esc_html__('Name', 'platty-world'); ?></th>
                                        <th><?php echo esc_html__('Latitude', 'platty-world'); ?></th>
                                        <th><?php echo esc_html__('Longitude', 'platty-world'); ?></th>
                                        <th><?php echo esc_html__('Size', 'platty-world'); ?></th>
                                        <th><?php echo esc_html__('URL', 'platty-world'); ?></th>
                                        <th><?php echo esc_html__('Actions', 'platty-world'); ?></th>
                                    </tr>
                                </thead>
                                <tbody id="platty-world-points-table">
                                    <!-- Conteúdo será carregado via JavaScript -->
                                    <?php
                                    // Fallback para quando JavaScript estiver desabilitado
                                    $points = $this->get_points();
                                    if (empty($points)) {
                                        echo '<tr><td colspan="6">' . esc_html__('No points registered.', 'platty-world') . '</td></tr>';
                                    } else {
                                        foreach ($points as $point) {
                                            echo '<tr>';
                                            echo '<td>' . esc_html($point['name']) . '</td>';
                                            echo '<td>' . esc_html($point['lat']) . '</td>';
                                            echo '<td>' . esc_html($point['lng']) . '</td>';
                                            echo '<td>' . esc_html($point['population']) . '</td>';
                                            echo '<td>' . (empty($point['url']) ? '-' : '<a href="' . esc_url($point['url']) . '" target="_blank">' . esc_url($point['url']) . '</a>') . '</td>';
                                            echo '<td class="actions">';
                                            echo '<button type="button" class="button edit-point" data-id="' . esc_attr($point['id']) . '">Edit</button> ';
                                            echo '<button type="button" class="button button-secondary delete-point" data-id="' . esc_attr($point['id']) . '">Delete</button>';
                                            echo '</td>';
                                            echo '</tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * AJAX: Salvar ponto
     */
    public function ajax_save_point() {
        // Garantir que nenhum conteúdo seja enviado antes das chamadas de cabeçalho
        Platty_World_Output_Buffer::clean();
        
        // Verificar nonce e permissões
        check_ajax_referer('platty_world_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
            exit;
        }
        
        // Validar dados
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        $lat = isset($_POST['lat']) ? floatval($_POST['lat']) : 0;
        $lng = isset($_POST['lng']) ? floatval($_POST['lng']) : 0;
        $population = isset($_POST['population']) ? intval($_POST['population']) : 1000000;
        $url = isset($_POST['url']) ? esc_url_raw(wp_unslash($_POST['url'])) : '';
        
        if (empty($name) || $lat === 0 || $lng === 0) {
            wp_send_json_error('Invalid data');
            exit;
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'platty_world_points';
        
        $data = array(
            'name' => $name,
            'lat' => $lat,
            'lng' => $lng,
            'population' => $population,
            'url' => $url,
        );
        
        // Atualizar ou inserir
        if ($id > 0) {
            $result = $wpdb->update(
                $table_name,
                $data,
                array('id' => $id)
            );
        } else {
            $result = $wpdb->insert(
                $table_name,
                $data
            );
            $id = $wpdb->insert_id;
        }
        
        if ($result === false) {
            wp_send_json_error('Database error: ' . $wpdb->last_error);
            exit;
        }
        
        // Retornar pontos atualizados
        wp_send_json_success(array(
            'message' => __('Point saved successfully!', 'platty-world'),
            'points' => $this->get_points()
        ));
    }
    
    /**
     * AJAX: Excluir ponto
     */
    public function ajax_delete_point() {
        // Limpar buffer de saída
        Platty_World_Output_Buffer::clean();
        
        check_ajax_referer('platty_world_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
            exit;
        }
        
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        if ($id <= 0) {
            wp_send_json_error('Invalid ID');
            exit;
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'platty_world_points';
        
        $result = $wpdb->delete(
            $table_name,
            array('id' => $id)
        );
        
        if ($result === false) {
            wp_send_json_error('Error deleting: ' . $wpdb->last_error);
            exit;
        }
        
        // Retornar pontos atualizados
        wp_send_json_success(array(
            'message' => __('Point deleted successfully!', 'platty-world'),
            'points' => $this->get_points()
        ));
    }
    
    /**
     * AJAX: Importar pontos
     */
    public function ajax_import_points() {
        // Limpar buffer de saída
        Platty_World_Output_Buffer::clean();
        
        check_ajax_referer('platty_world_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
            exit;
        }
        
        $json_data = isset($_POST['data']) ? sanitize_text_field(wp_unslash($_POST['data'])) : '';
        
        if (empty($json_data)) {
            wp_send_json_error('Invalid data');
            exit;
        }
        
        $points = json_decode(stripslashes($json_data), true);
        
        if (!is_array($points)) {
            wp_send_json_error('Invalid JSON format');
            exit;
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'platty_world_points';
        
        // Limpar tabela (opcional)
        if (isset($_POST['clear']) && $_POST['clear'] === 'true') {
            $wpdb->query("TRUNCATE TABLE `{$wpdb->prefix}platty_world_points`");
        }
        
        // Inserir pontos
        $count = 0;
        $errors = 0;
        
        foreach ($points as $point) {
            if (isset($point['name'], $point['lat'], $point['lng'])) {
                $result = $wpdb->insert(
                    $table_name,
                    array(
                        'name' => sanitize_text_field($point['name']),
                        'lat' => floatval($point['lat']),
                        'lng' => floatval($point['lng']),
                        'population' => isset($point['population']) ? intval($point['population']) : 1000000,
                        'url' => isset($point['url']) ? esc_url_raw($point['url']) : '',
                    )
                );
                
                if ($result) {
                    $count++;
                } else {
                    $errors++;
                }
            }
        }
        
        // Retornar pontos atualizados
        wp_send_json_success(array(
            /* translators: %1$d: number of points imported successfully, %2$d: number of errors */
            'message' => sprintf(__('%1$d pontos importados com sucesso! (%2$d erros)', 'platty-world'), $count, $errors),
            'points' => $this->get_points()
        ));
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