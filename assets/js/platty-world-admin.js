/**
 * Platty World - Script admin
 */
(function($) {
    'use strict';
    
    // Quando o DOM estiver pronto
    $(document).ready(function() {
        // Marcar que JavaScript está ativado
        $('body').addClass('js-enabled');
        $('#platty-world-add-point-form').removeClass('no-js');
        $('#platty-world-form-loading').hide();
        
        // Verificar e corrigir os dados dos pontos se necessário
        validatePointsData();
        
        // Inicializar componentes
        initGlobePreview();
        renderPointsTable();
        initFormHandlers();
        initImportExport();
        
    });
    
    /**
     * Validar e corrigir os dados dos pontos
     */
    function validatePointsData() {
        // Garantir que plattyWorldAdmin existe e tem uma propriedade points
        if (!plattyWorldAdmin || !plattyWorldAdmin.points) {
            plattyWorldAdmin = plattyWorldAdmin || {};
            plattyWorldAdmin.points = [];
            return;
        }
        
        // Verificar se os pontos têm o formato correto
        plattyWorldAdmin.points = plattyWorldAdmin.points.filter(function(point) {
            return point && typeof point === 'object' && 
                   point.hasOwnProperty('id') && 
                   point.hasOwnProperty('name') && 
                   point.hasOwnProperty('lat') && 
                   point.hasOwnProperty('lng');
        });
        
        // Converter campos numéricos para números
        plattyWorldAdmin.points.forEach(function(point) {
            point.id = parseInt(point.id, 10);
            point.lat = parseFloat(point.lat);
            point.lng = parseFloat(point.lng);
            point.population = parseInt(point.population, 10);
        });
    }
    
    /**
     * Inicializar o globo de pré-visualização
     */
    function initGlobePreview() {
        // Verificar se o elemento do globo existe
        var globeElement = document.getElementById('platty-world-preview');
        if (!globeElement || typeof Globe === 'undefined') {
            return;
        }
        
        // Pontos do globo
        var points = plattyWorldAdmin.points || [];
        
        try {
            // Criar instância do globo
            var myGlobe = Globe()
                .globeImageUrl('https://cdn.jsdelivr.net/npm/three-globe/example/img/earth-night.jpg')
                .backgroundImageUrl('https://cdn.jsdelivr.net/npm/three-globe/example/img/night-sky.png')
                .width(globeElement.clientWidth)
                .height(globeElement.clientHeight)
                .labelDotRadius(function(d) { return Math.sqrt(d.population) * 4e-4; })
                .labelSize(function(d) { return Math.sqrt(d.population) * 4e-4; })
                .labelText('name')
                .labelResolution(2)
                .labelAltitude(0.01)
                .labelColor(function() { return 'rgba(255, 165, 0, 0.75)'; })
                .onLabelClick(function(label) {
                    if (label) {
                        fillEditForm(label);
                    }
                });
                
            // Aplicar ao elemento DOM
            myGlobe(globeElement);
            
            // Adicionar pontos ao globo
            if (points && points.length > 0) {
                myGlobe.labelsData(points);
            }
            
            // Autorotação (opcional)
            var autoRotate = true;
            var autoRotateSpeed = 0.3;
            var initialRotation = { x: 0, y: 0, z: 0 };
            var currentRotation = Object.assign({}, initialRotation);
            
            function animate() {
                if (autoRotate) {
                    currentRotation.y += autoRotateSpeed * 0.01;
                    myGlobe.rotation(currentRotation);
                }
                requestAnimationFrame(animate);
            }
            
            animate();
            
            // Salvar globo na variável global para atualização posterior
            window.plattyWorldGlobe = myGlobe;
            
        } catch (error) {
        }
    }
    
    /**
     * Renderizar tabela de pontos
     */
    function renderPointsTable() {
        var $table = $('#platty-world-points-table');
        var points = plattyWorldAdmin.points || [];
        
        // Limpar apenas se JavaScript estiver ativo
        if ($('body').hasClass('js-enabled')) {
            $table.empty();
            
            if (points.length === 0) {
                $table.append('<tr><td colspan="6">' + 'No points registered.' + '</td></tr>');
                return;
            }
            
            $.each(points, function(index, point) {
                var $row = $('<tr></tr>');
                
                $row.append('<td>' + $('<div>').text(point.name || '').html() + '</td>');
                $row.append('<td>' + (point.lat || '') + '</td>');
                $row.append('<td>' + (point.lng || '') + '</td>');
                $row.append('<td>' + (point.population || '') + '</td>');
                
                var urlCell = point.url ? '<a href="' + $('<div>').text(point.url).html() + '" target="_blank">' + $('<div>').text(point.url).html() + '</a>' : '-';
                $row.append('<td>' + urlCell + '</td>');
                
                var actions = '<td class="actions">';
                actions += '<button type="button" class="button edit-point" data-id="' + point.id + '">Edit</button> ';
                actions += '<button type="button" class="button button-secondary delete-point" data-id="' + point.id + '">Delete</button>';
                actions += '</td>';
                
                $row.append(actions);
                
                $table.append($row);
            });
        }
        
        // Adicionar manipuladores de eventos aos botões
        attachTableEventHandlers();
    }
    
    /**
     * Anexar manipuladores de eventos à tabela
     */
    function attachTableEventHandlers() {
        // Remover manipuladores existentes para evitar duplicação
        $('.edit-point').off('click');
        $('.delete-point').off('click');
        
        // Adicionar manipuladores para edição
        $('.edit-point').on('click', function() {
            var id = $(this).data('id');
            var point = getPointById(id);
            
            if (point) {
                fillEditForm(point);
                
                // Rolar para o formulário
                $('html, body').animate({
                    scrollTop: $('#platty-world-add-point-form').offset().top - 50
                }, 500);
            }
        });
        
        // Adicionar manipuladores para exclusão
        $('.delete-point').on('click', function() {
            var id = $(this).data('id');
            var point = getPointById(id);
            
            if (point && confirm('Are you sure you want to delete the point "' + (point.name || '') + '"?')) {
                deletePoint(id);
            }
        });
    }
    
    /**
     * Obter ponto pelo ID
     */
    function getPointById(id) {
        var points = plattyWorldAdmin.points || [];
        
        for (var i = 0; i < points.length; i++) {
            if (parseInt(points[i].id) === parseInt(id)) {
                return points[i];
            }
        }
        
        return null;
    }
    
    /**
     * Preencher formulário para edição
     */
    function fillEditForm(point) {
        $('#point-id').val(point.id);
        $('#point-name').val(point.name);
        $('#point-lat').val(point.lat);
        $('#point-lng').val(point.lng);
        $('#point-population').val(point.population);
        $('#point-url').val(point.url || '');
        
        $('#platty-world-save-point').text('Update Point');
        $('#platty-world-reset-form').show();
        
        // Rolar para o formulário
        $('html, body').animate({
            scrollTop: $('#platty-world-add-point-form').offset().top - 50
        }, 500);
    }
    
    /**
     * Limpar formulário
     */
    function resetForm() {
        $('#point-id').val('');
        $('#platty-world-add-point-form')[0].reset();
        $('#platty-world-save-point').text('Save Point');
        $('#platty-world-reset-form').hide();
    }
    
    /**
     * Inicializar manipuladores de formulário
     */
    function initFormHandlers() {
        // Botão de adicionar novo ponto
        $('#add-new-point-btn').on('click', function(e) {
            e.preventDefault();
            resetForm();
            
            // Rolar para o formulário
            $('html, body').animate({
                scrollTop: $('#platty-world-add-point-form').offset().top - 50
            }, 500);
            
            // Destacar o formulário brevemente
            $('#platty-world-add-point-form').addClass('highlight-form');
            setTimeout(function() {
                $('#platty-world-add-point-form').removeClass('highlight-form');
            }, 1500);
        });
        
        // Formulário de adicionar/editar ponto
        $('#platty-world-add-point-form').on('submit', function(e) {
            e.preventDefault();
            
            var formData = {
                id: $('#point-id').val(),
                name: $('#point-name').val(),
                lat: $('#point-lat').val(),
                lng: $('#point-lng').val(),
                population: $('#point-population').val(),
                url: $('#point-url').val(),
                action: 'platty_world_save_point',
                nonce: plattyWorldAdmin.nonce
            };
            
            // Enviar dados via AJAX
            $.ajax({
                url: plattyWorldAdmin.ajaxurl,
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    $('#platty-world-save-point').prop('disabled', true).text('Saving...');
                },
                success: function(response) {
                    if (response.success) {
                        // Exibir mensagem no estilo do WordPress
                        displayAdminNotice(response.data.message, 'success');
                        
                        // Atualizar dados
                        if (response.data && response.data.points) {
                            plattyWorldAdmin.points = response.data.points;
                            // Forçar renderização da tabela
                            renderPointsTable();
                            // Atualizar pontos no globo
                            updateGlobePoints();
                        }
                        
                        resetForm();
                    } else {
                        displayAdminNotice('Error saving: ' + (response.data || 'Unknown error'), 'error');
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error communicating with server: ' + error);
                },
                complete: function() {
                    $('#platty-world-save-point').prop('disabled', false).text('Save Point');
                }
            });
        });
        
        // Botão de resetar formulário
        $('#platty-world-reset-form').on('click', function() {
            resetForm();
        });
    }
    
    /**
     * Excluir ponto
     */
    function deletePoint(id) {
        // Enviar dados via AJAX
        $.ajax({
            url: plattyWorldAdmin.ajaxurl,
            type: 'POST',
            data: {
                action: 'platty_world_delete_point',
                id: id,
                nonce: plattyWorldAdmin.nonce
            },
            beforeSend: function() {
                // Desabilitar temporariamente a tabela
                $('#platty-world-points-table button').prop('disabled', true);
            },
            success: function(response) {
                if (response.success) {
                    displayAdminNotice(response.data.message, 'success');
                    
                    // Atualizar dados apenas se a resposta contiver pontos válidos
                    if (response.data && response.data.points) {
                        plattyWorldAdmin.points = response.data.points;
                        // Forçar renderização da tabela
                        renderPointsTable();
                        // Atualizar pontos no globo
                        updateGlobePoints();
                    }
                } else {
                        displayAdminNotice('Error deleting: ' + (response.data || 'Unknown error'), 'error');
                }
            },
            error: function(xhr, status, error) {
                displayAdminNotice('Error communicating with server: ' + error, 'error');
            },
            complete: function() {
                $('#platty-world-points-table button').prop('disabled', false);
            }
        });
    }
    
    /**
     * Atualizar pontos no globo
     */
    function updateGlobePoints() {
        if (window.plattyWorldGlobe) {
            try {
                window.plattyWorldGlobe.labelsData(plattyWorldAdmin.points || []);
            } catch (error) {
            }
        } else {
            // Tentar reinicializar o globo
            initGlobePreview();
        }
    }
    
    /**
     * Inicializar importação e exportação
     */
    function initImportExport() {
        // Exportar pontos
        $('#platty-world-export').on('click', function() {
            var points = plattyWorldAdmin.points || [];
            var jsonStr = JSON.stringify(points, null, 2);
            
            $('#platty-world-export-data').val(jsonStr);
            $('#platty-world-export-output').show();
        });
        
        // Gatilho para importar pontos
        $('#platty-world-import-trigger').on('click', function() {
            $('#platty-world-import').click();
        });
        
        // Importar pontos
        $('#platty-world-import').on('change', function(e) {
            var file = e.target.files[0];
            
            if (!file) {
                return;
            }
            
            var reader = new FileReader();
            
            reader.onload = function(e) {
                var contents = e.target.result;
                
                try {
                    var points = JSON.parse(contents);
                    
                    if (!Array.isArray(points)) {
                        throw new Error('File must contain a JSON array.');
                    }
                    
                    var clearTable = confirm('Do you want to clear existing points before importing?');
                    
                    // Enviar dados via AJAX
                    $.ajax({
                        url: plattyWorldAdmin.ajaxurl,
                        type: 'POST',
                        data: {
                            action: 'platty_world_import_points',
                            data: contents,
                            clear: clearTable ? 'true' : 'false',
                            nonce: plattyWorldAdmin.nonce
                        },
                        beforeSend: function() {
                            $('#platty-world-import-trigger').prop('disabled', true).text('Importing...');
                        },
                        success: function(response) {
                            if (response.success) {
                                displayAdminNotice(response.data.message, 'success');
                                
                                // Atualizar dados apenas se a resposta contiver pontos válidos
                                if (response.data && response.data.points) {
                                    plattyWorldAdmin.points = response.data.points;
                                    // Forçar renderização da tabela
                                    renderPointsTable();
                                    // Atualizar pontos no globo
                                    updateGlobePoints();
                                }
                            } else {
                                displayAdminNotice('Error importing: ' + response.data, 'error');
                            }
                        },
                        error: function() {
                            displayAdminNotice('Error communicating with server.', 'error');
                        },
                        complete: function() {
                            $('#platty-world-import-trigger').prop('disabled', false).text('Import Points');
                            $('#platty-world-import').val('');
                        }
                    });
                } catch (error) {
                    displayAdminNotice('Error processing file: ' + error.message, 'error');
                }
            };
            
            reader.readAsText(file);
        });
    }
    
    /**
     * Exibir mensagem de notificação no estilo do WordPress
     */
    function displayAdminNotice(message, type) {
        // Remover notificações anteriores
        $('.platty-world-admin-notice').remove();
        
        // Criar nova notificação
        var noticeClass = type === 'error' ? 'notice-error' : 'notice-success';
        var $notice = $('<div class="notice ' + noticeClass + ' is-dismissible platty-world-admin-notice"><p>' + message + '</p></div>');
        
        // Adicionar ao topo da página
        $('.wrap > h1').after($notice);
        
        // Configurar botão de fechar
        $notice.append('<button type="button" class="notice-dismiss"><span class="screen-reader-text">Dismiss this notice.</span></button>');
        
        // Manipular clique no botão de fechar
        $notice.find('.notice-dismiss').on('click', function() {
            $(this).parent().fadeOut(300, function() { $(this).remove(); });
        });
        
        // Rolar para o topo da página para garantir que a mensagem seja vista
        $('html, body').animate({ scrollTop: 0 }, 300);
        
        // Configurar para desaparecer após 5 segundos
        setTimeout(function() {
            $notice.fadeOut(500, function() { $(this).remove(); });
        }, 5000);
    }
    
})(jQuery); 