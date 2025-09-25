/**
 * Platty World - Script frontend
 */
(function($) {
    'use strict';
    
    // Quando o DOM estiver pronto
    $(document).ready(function() {
        initGlobe();
    });
    
    /**
     * Inicializar o globo
     */
    function initGlobe() {
        // Verificar se o elemento do globo existe
        var globeElement = document.getElementById('platty-world-globe');
        if (!globeElement || typeof Globe === 'undefined') {
            return;
        }
        
        // Elemento do tooltip
        var tooltip = document.getElementById('platty-world-tooltip');
        
        // Pontos do globo
        var points = plattyWorldData.points || [];
        
        // Verificar se está em modo tela cheia
        var isFullscreen = plattyWorldData.fullscreen || false;
        
        // Configurações de qualidade
        var globeQuality = {
            labelResolution: isFullscreen ? 4 : 2, // Maior resolução em tela cheia
            atmosphereAltitude: isFullscreen ? 0.25 : 0.15, // Atmosfera mais detalhada
            globePixel: isFullscreen ? 96 : 64, // Resolução do globo
        };
        
        // Criar instância do globo
        var myGlobe = Globe()
            .globeImageUrl('https://cdn.jsdelivr.net/npm/three-globe/example/img/earth-night.jpg')
            .backgroundImageUrl('https://cdn.jsdelivr.net/npm/three-globe/example/img/night-sky.png')
            .width(globeElement.clientWidth)
            .height(globeElement.clientHeight)
            .labelDotRadius(function(d) { return Math.sqrt(d.population) * 4e-4; })
            .labelSize(function(d) { return Math.sqrt(d.population) * 4e-4; })
            .labelText('name')
            .labelResolution(globeQuality.labelResolution)
            .atmosphereAltitude(globeQuality.atmosphereAltitude)
            .labelAltitude(0.01)
            .labelColor(function() { return 'rgba(255, 165, 0, 0.75)'; })
            .onLabelHover(function(label) {
                if (label) {
                    var content = '<div>' + (label.name || '').toString();
                    if (label.url) {
                        content += '<br><a href="' + label.url + '" target="_blank">Visit site</a>';
                    }
                    content += '</div>';
                    
                    tooltip.innerHTML = content;
                    tooltip.style.display = 'block';
                } else {
                    tooltip.style.display = 'none';
                }
            })
            .onLabelClick(function(label) {
                if (label && label.url) {
                    window.open(label.url, '_blank');
                }
            });
            
        // Aplicar a instância ao elemento
        myGlobe(globeElement);
        
        // Adicionar pontos ao globo
        myGlobe.labelsData(points);
        
        // Atualizar posição do tooltip
        globeElement.addEventListener('mousemove', function(event) {
            tooltip.style.left = (event.clientX) + 'px';
            tooltip.style.top = (event.clientY - 40) + 'px';
        });
        
        // Detectar redimensionamento da janela
        window.addEventListener('resize', function() {
            myGlobe
                .width(globeElement.clientWidth)
                .height(globeElement.clientHeight);
        });
        
        // Configurar botão de fechar tela cheia
        if (isFullscreen) {
            var closeButton = document.getElementById('platty-world-close');
            if (closeButton) {
                closeButton.addEventListener('click', function() {
                    // Ocultar o container de tela cheia
                    var container = document.querySelector('.platty-world-fullscreen');
                    if (container) {
                        container.style.display = 'none';
                    }
                    
                    // Voltar para a página anterior se necessário
                    if (window.history && window.history.back) {
                        window.history.back();
                    }
                });
            }
            
            // Configurar tecla ESC para sair da tela cheia
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    var closeButton = document.getElementById('platty-world-close');
                    if (closeButton) {
                        closeButton.click();
                    }
                }
            });
        }
        
        // Autorotação (opcional)
        var autoRotate = true;
        var autoRotateSpeed = isFullscreen ? 0.2 : 0.3; // Rotação mais lenta em tela cheia para melhor visualização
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
    }
    
})(jQuery); 