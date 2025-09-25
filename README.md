# Platty World

Um plugin WordPress que adiciona um globo terrestre interativo 3D com pontos personalizáveis.

## Recursos

- Exibe um globo terrestre 3D interativo
- Permite adicionar pontos personalizados com URLs
- Suporta modo de tela cheia sem bordas
- Totalmente personalizável através de shortcodes

## Uso

### Shortcode Básico

```
[platty_world]
```

### Opções de Personalização

```
[platty_world height="600px" width="100%" background_color="#000011"]
```

### Modo Tela Cheia (sem bordas arredondadas e alta qualidade)

```
[platty_world fullscreen="true"]
```

## Parâmetros do Shortcode

| Parâmetro | Descrição | Valor Padrão |
|-----------|-----------|--------------|
| height | Altura do globo | 500px |
| width | Largura do globo | 100% |
| background_color | Cor de fundo | #000011 |
| fullscreen | Modo tela cheia | false |

## Notas de Uso

### Modo Tela Cheia

O modo tela cheia ocupa toda a janela do navegador e:
- Remove as bordas arredondadas
- Aumenta a qualidade de renderização
- Adiciona um botão para fechar
- Permite usar a tecla ESC para sair
- Otimiza a navegação para melhor desempenho

## Instalação

1. Faça upload da pasta `platty-world` para o diretório `/wp-content/plugins/`
2. Ative o plugin através do menu 'Plugins' no WordPress
3. Vá para o menu 'Platty World' para adicionar pontos
4. Use o shortcode `[platty_world]` em qualquer página ou post

## Descrição

O Platty World transforma seu site WordPress com um globo interativo 3D onde você pode adicionar pontos personalizados de interesse. Cada ponto pode ter um link associado e um tamanho personalizado.

### Características

- Interface administrador para adicionar, editar e remover pontos
- Visualização 3D do planeta Terra
- Pontos clicáveis com links personalizáveis
- Tamanho ajustável para cada ponto
- Importação e exportação de dados em formato JSON
- Shortcode para inserir o globo em qualquer página ou post
- Rotação automática do globo
- Totalmente responsivo

## Adicionar pontos ao globo

1. Navegue até Platty World no menu de administração do WordPress
2. Preencha o formulário "Adicionar Ponto" com as seguintes informações:
   - **Nome do Local**: Nome que será exibido no tooltip
   - **Latitude**: Coordenada de latitude (ex: -8.0584 para Recife)
   - **Longitude**: Coordenada de longitude (ex: -34.8848 para Recife)
   - **Tamanho do Ponto**: Valor que determina o tamanho visual do ponto (quanto maior, mais visível)
   - **URL (opcional)**: Link para onde o usuário será redirecionado ao clicar no ponto
3. Clique em "Salvar Ponto"

## Importar e Exportar pontos

Na página de administração do plugin, você pode:

1. **Exportar**: Clique em "Exportar Pontos" para obter um arquivo JSON com todos os pontos configurados
2. **Importar**: Clique em "Importar Pontos" e selecione um arquivo JSON previamente exportado

## Personalizações

Para desenvolvedores, o plugin foi estruturado para permitir personalizações adicionais:

- Arquivos CSS em `/assets/css/`
- Scripts JavaScript em `/assets/js/`
- Lógica de negócios em `/includes/`

## Requisitos

- WordPress 5.0 ou superior
- PHP 7.0 ou superior
- Navegador moderno com suporte a WebGL

## Créditos

Este plugin utiliza a biblioteca [Globe.gl](https://globe.gl/) para renderização do globo 3D. 