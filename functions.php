<?php
/**
 * Academia Itapetinguense de Letras - Tema WordPress
 * functions.php
 */

if (!defined('AIL_THEME_DIR')) {
    define('AIL_THEME_DIR', get_template_directory());
}
if (!defined('AIL_THEME_URI')) {
    define('AIL_THEME_URI', get_template_directory_uri());
}

require_once AIL_THEME_DIR . '/inc/instagram-feed.php';

/* =========================================================
   1. Suporte a recursos do WordPress
   ========================================================= */
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('custom-logo');
add_theme_support('html5', ['comment-form', 'comment-list', 'search-form', 'gallery', 'caption']);
add_theme_support('customize-selective-refresh-widgets');

/* =========================================================
   2. Registrar menus de navegação
   ========================================================= */
function ail_register_menus() {
    register_nav_menus([
        'primary' => __('Menu Principal', 'ail-theme'),
        'footer'  => __('Menu do Rodapé', 'ail-theme'),
    ]);
}
add_action('after_setup_theme', 'ail_register_menus');

/* =========================================================
   3. Custom Post Types
   ========================================================= */

/* --- Acadêmicos (20 cadeiras) --- */
function ail_create_academicos_cpt() {
    $labels = [
        'name'               => _x('Acadêmicos', 'post type general name', 'ail-theme'),
        'singular_name'      => _x('Acadêmico', 'post type singular name', 'ail-theme'),
        'menu_name'          => _x('Acadêmicos', 'admin menu', 'ail-theme'),
        'name_admin_bar'     => _x('Acadêmico', 'add new on admin bar', 'ail-theme'),
        'add_new'            => _x('Adicionar Novo', 'ail-theme'),
        'add_new_item'       => __('Adicionar Novo Acadêmico', 'ail-theme'),
        'new_item'           => __('Novo Acadêmico', 'ail-theme'),
        'edit_item'          => __('Editar Acadêmico', 'ail-theme'),
        'view_item'          => __('Ver Acadêmico', 'ail-theme'),
        'all_items'          => __('Todos os Acadêmicos', 'ail-theme'),
        'search_items'       => __('Buscar Acadêmicos', 'ail-theme'),
        'not_found'          => __('Nenhum acadêmico encontrado.', 'ail-theme'),
    ];
    $args = [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => 'academico',
        'rewrite'            => ['slug' => 'academico'],
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 25,
        'menu_icon'          => 'dashicons-groups',
        'supports'           => ['title', 'editor', 'thumbnail'],
        'show_in_rest'       => true,
    ];
    register_post_type('academicos', $args);
}
add_action('init', 'ail_create_academicos_cpt');

/* --- Diretoria (gestão atual) --- */
function ail_create_diretoria_cpt() {
    $labels = [
        'name'               => _x('Diretoria', 'post type general name', 'ail-theme'),
        'singular_name'      => _x('Diretor', 'post type singular name', 'ail-theme'),
        'menu_name'          => _x('Diretoria', 'admin menu', 'ail-theme'),
        'name_admin_bar'     => _x('Diretor', 'add new on admin bar', 'ail-theme'),
        'add_new'            => _x('Adicionar Novo', 'ail-theme'),
        'add_new_item'       => __('Adicionar Novo Diretor', 'ail-theme'),
        'new_item'           => __('Novo Diretor', 'ail-theme'),
        'edit_item'          => __('Editar Diretor', 'ail-theme'),
        'view_item'          => __('Ver Diretor', 'ail-theme'),
        'all_items'          => __('Todos os Diretores', 'ail-theme'),
        'search_items'       => __('Buscar Diretores', 'ail-theme'),
        'not_found'          => __('Nenhum diretor encontrado.', 'ail-theme'),
    ];
    $args = [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => 'diretor',
        'rewrite'            => ['slug' => 'diretor'],
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 26,
        'menu_icon'          => 'dashicons-admin-users',
        'supports'           => ['title', 'editor', 'thumbnail'],
        'show_in_rest'       => true,
    ];
    register_post_type('diretoria', $args);
}
add_action('init', 'ail_create_diretoria_cpt');

/* --- Presidentes (linha do tempo) --- */
function ail_create_presidentes_cpt() {
    $labels = [
        'name'               => _x('Presidentes', 'post type general name', 'ail-theme'),
        'singular_name'      => _x('Presidente', 'post type singular name', 'ail-theme'),
        'menu_name'          => _x('Presidentes', 'admin menu', 'ail-theme'),
        'name_admin_bar'     => _x('Presidente', 'add new on admin bar', 'ail-theme'),
        'add_new'            => _x('Adicionar Novo', 'ail-theme'),
        'add_new_item'       => __('Adicionar Novo Presidente', 'ail-theme'),
        'new_item'           => __('Novo Presidente', 'ail-theme'),
        'edit_item'          => __('Editar Presidente', 'ail-theme'),
        'view_item'          => __('Ver Presidente', 'ail-theme'),
        'all_items'          => __('Todos os Presidentes', 'ail-theme'),
        'search_items'       => __('Buscar Presidentes', 'ail-theme'),
        'not_found'          => __('Nenhum presidente encontrado.', 'ail-theme'),
    ];
    $args = [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => 'presidente',
        'rewrite'            => ['slug' => 'presidente'],
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 27,
        'menu_icon'          => 'dashicons-awards',
        'supports'           => ['title', 'editor', 'thumbnail'],
        'show_in_rest'       => true,
    ];
    register_post_type('presidentes', $args);
}
add_action('init', 'ail_create_presidentes_cpt');

/* --- Editais / Concursos --- */
function ail_create_editais_cpt() {
    $labels = [
        'name'               => _x('Editais', 'post type general name', 'ail-theme'),
        'singular_name'      => _x('Edital', 'post type singular name', 'ail-theme'),
        'menu_name'          => _x('Editais', 'admin menu', 'ail-theme'),
        'name_admin_bar'     => _x('Edital', 'add new on admin bar', 'ail-theme'),
        'add_new'            => _x('Adicionar Novo', 'ail-theme'),
        'add_new_item'       => __('Adicionar Novo Edital', 'ail-theme'),
        'new_item'           => __('Novo Edital', 'ail-theme'),
        'edit_item'          => __('Editar Edital', 'ail-theme'),
        'view_item'          => __('Ver Edital', 'ail-theme'),
        'all_items'          => __('Todos os Editais', 'ail-theme'),
        'search_items'       => __('Buscar Editais', 'ail-theme'),
        'not_found'          => __('Nenhum edital encontrado.', 'ail-theme'),
    ];
    $args = [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => 'edital',
        'rewrite'            => ['slug' => 'edital'],
        'capability_type'    => 'post',
        'has_archive'        => 'editais',
        'hierarchical'       => false,
        'menu_position'      => 28,
        'menu_icon'          => 'dashicons-text-page',
        'supports'           => ['title', 'editor', 'thumbnail'],
        'show_in_rest'       => true,
    ];
    register_post_type('editais', $args);
}
add_action('init', 'ail_create_editais_cpt');

/* =========================================================
   4. Enqueue de assets (CSS, JS, fontes)
   ========================================================= */
function ail_enqueue_assets() {
    // CSS principal do tema (todo o estilo do protótipo)
    wp_enqueue_style('ail-style', AIL_THEME_URI . '/assets/css/style.css', [], '13.93', 'all');

    // JS principal (menu mobile, scroll, reveal, etc.)
    wp_enqueue_script('ail-main', AIL_THEME_URI . '/assets/js/main.js', [], '3.6', true);

    // Ícone do site
    wp_enqueue_style('ail-favicon', AIL_THEME_URI . '/assets/img/favicon.svg', [], '1.0', 'any');

    // Remover jQuery migrator (removido no WordPress 6.9+)
    wp_deregister_script('jquery-migrate');
    // Remover jquery-migrate de quaisquer dependências de scripts registrados
    global $wp_scripts;
    if (isset($wp_scripts)) {
        foreach ($wp_scripts->registered as $handle => $script) {
            if (!empty($script->deps) && in_array('jquery-migrate', $script->deps, true)) {
                $wp_scripts->registered[$handle]->deps = array_diff($script->deps, ['jquery-migrate']);
            }
        }
    }
}
add_action('wp_enqueue_scripts', 'ail_enqueue_assets');

/* =========================================================
   7. Suprimir avisos de deprecated/notice no frontend
   ========================================================= */
function ail_suppress_deprecated_notices() {
    // Não exibir erros/warnings/notices de deprecated no frontend
    if (!defined('WP_DEBUG_DISPLAY') || !WP_DEBUG_DISPLAY) {
        return;
    }
    @ini_set('display_errors', 0);
}
add_action('init', 'ail_suppress_deprecated_notices', 1);

/* Remover jquery-migrate de qualquer fila de enqueue */
function ail_remove_jquery_migrate() {
    wp_deregister_script('jquery-migrate');
}
add_action('wp_print_scripts', 'ail_remove_jquery_migrate', 100);
add_action('wp_print_footer_scripts', 'ail_remove_jquery_migrate', 100);

/* =========================================================
   5. Página inicial estática
   ========================================================= */
// Não forçar aqui; será definido via WP-CLI ou painel

/* =========================================================
   6. Funções auxiliares
   ========================================================= */

/* Retorna o link ativo para o menu com base na URL atual
   Links com âncora (#) são resolvidos no cliente via main.js (hash). */
function ail_is_active($url) {
    if ($url === '#' || $url === '') {
        return '';
    }
    $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $url_path = parse_url($url, PHP_URL_PATH);
    $url_fragment = parse_url($url, PHP_URL_FRAGMENT);
    if ($url_fragment) {
        return '';
    }
    return rtrim((string) $url_path, '/') === rtrim((string) $current, '/') ? 'is-active' : '';
}

/* Título da breadcrumb */
function ail_breadcrumb_title($slug) {
    $titles = [
        'home'          => 'Início',
        'academia'      => 'A Academia',
        'diretoria'     => 'Diretoria',
        'presidentes'   => 'Presidentes',
        'estatuto'      => 'Estatuto',
        'academicos'    => 'Acadêmicos',
        'producoes'     => 'Produções literárias',
        'sede'          => 'A sede',
        'concursos'     => 'Concursos',
        'contato'       => 'Contato',
    ];
    return $titles[$slug] ?? ucfirst($slug);
}

/* Exibe o menu principal com dropdowns (reproduz o HTML do protótipo) */
function ail_main_menu($theme_location = 'primary') {
    $locations = get_nav_menu_locations();
    $menu_id = $locations[$theme_location] ?? 0;
    if (!$menu_id) return;

    $menu_items = wp_get_nav_menu_items($menu_id, ['orderby' => 'menu_order']);
    if (!$menu_items) return;

    // Agrupar itens que têm filhos (submenus)
    $parents = [];
    $children = [];
    foreach ($menu_items as $item) {
        if ($item->menu_item_parent) {
            $children[$item->menu_item_parent][] = $item;
        } else {
            $parents[] = $item;
        }
    }

    // Itens sem link (URL "#") aparecem como texto, sem âncora clicável
    // O item ativo vira <span> (sem acesso ao clique), mantendo data-ail-url para o JS
    $render_dropdown_child = function ($child) {
        if ($child->url === '#' || $child->url === '') {
            echo '<span class="dropdown-disabled">' . esc_html($child->title) . '</span>';
            return;
        }
        $c_active = ail_is_active($child->url);
        $url_attr = ' data-ail-url="' . esc_url($child->url) . '"';
        if ($c_active) {
            echo '<span class="is-active" aria-current="page"' . $url_attr . '>' . esc_html($child->title) . '</span>';
            return;
        }
        echo '<a' . $url_attr . ' href="' . esc_url($child->url) . '">' . esc_html($child->title) . '</a>';
    };

    echo '<ul class="nav-list">';
    foreach ($parents as $item) {
        $active = ail_is_active($item->url);
        $has_children = isset($children[$item->ID]);
        $chev = $has_children
            ? '<svg class="chev" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>'
            : '';

        echo '<li class="nav-item">';
        $url_attr = ' data-ail-url="' . esc_url($item->url) . '"';
        if ($active) {
            echo '<span class="nav-link is-active" aria-current="page"' . $url_attr . '>' . esc_html($item->title) . $chev . '</span>';
        } else {
            echo '<a class="nav-link"' . $url_attr . ' href="' . esc_url($item->url) . '">' . esc_html($item->title) . $chev . '</a>';
        }

        if ($has_children) {
            // Dropdown largo para "A Academia" (2 colunas), padrão para os demais
            $wide = ($item->title === 'A Academia') ? 'dropdown dropdown-wide' : 'dropdown';
            echo '<div class="' . esc_attr($wide) . '">';
            if ($wide === 'dropdown dropdown-wide') {
                // Dividir filhos por conteúdo: Institucional | Audiências públicas
                $col1 = [];
                $col2 = [];
                foreach ($children[$item->ID] as $child) {
                    if (strpos($child->url, 'audiencias-publicas') !== false || stripos($child->title, 'audiência') !== false) {
                        $col2[] = $child;
                    } else {
                        $col1[] = $child;
                    }
                }
                echo '<div><p class="dropdown-title">Institucional</p>';
                foreach ($col1 as $child) {
                    $render_dropdown_child($child);
                }
                echo '</div>';
                if ($col2) {
                    echo '<div>';
                    if (count($col2) > 1 || stripos($col2[0]->title, 'audiência') === false) {
                        echo '<p class="dropdown-title">Audiências públicas</p>';
                    }
                    foreach ($col2 as $child) {
                        $render_dropdown_child($child);
                    }
                    echo '</div>';
                }
            } else {
                foreach ($children[$item->ID] as $child) {
                    $render_dropdown_child($child);
                }
            }
            echo '</div>';
        }
        echo '</li>';
    }
    echo '</ul>';
}
add_shortcode('ail_main_menu', 'ail_main_menu_shortcode');
function ail_main_menu_shortcode() {
    ob_start();
    ail_main_menu();
    return ob_get_clean();
}


